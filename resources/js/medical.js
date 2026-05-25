import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import frLocale from '@fullcalendar/core/locales/fr';
import Chart from 'chart.js/auto';

/**
 * MEDICAL MANAGEMENT SYSTEM - Professional JavaScript
 * ============================================================================
 * Features:
 * - Alpine.js components for interactivity
 * - FullCalendar.js for appointment management
 * - Chart.js for analytics dashboard
 * - Toast notification system
 * - Mobile sidebar toggle
 * - CSRF token handling
 */

// ============================================================================
// UTILITY FUNCTIONS
// ============================================================================

/**
 * Get CSRF token from meta tag or form
 */
function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.content || 
         document.querySelector('input[name="_token"]')?.value || '';
}

/**
 * Fetch with CSRF token and error handling
 */
async function medicalFetch(url, options = {}) {
  const defaultOptions = {
    headers: {
      'X-CSRF-TOKEN': getCsrfToken(),
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    },
  };

  const finalOptions = {
    ...defaultOptions,
    ...options,
    headers: {
      ...defaultOptions.headers,
      ...(options.headers || {}),
    },
  };

  try {
    const response = await fetch(url, finalOptions);
    if (!response.ok) {
      throw new Error(`HTTP Error: ${response.status}`);
    }
    return response;
  } catch (error) {
    console.error('Fetch error:', error);
    showToast('Une erreur est survenue', 'error');
    throw error;
  }
}

// ============================================================================
// TOAST NOTIFICATION SYSTEM
// ============================================================================

/**
 * Show toast notification
 * @param {string} message - Message to display
 * @param {string} type - Type: success, error, warning, info
 * @param {number} duration - Duration in ms (default 3500)
 */
function showToast(message, type = 'success', duration = 3500) {
  const toast = document.createElement('div');
  toast.className = `toast toast-${type} animate-slide-in-right`;
  
  const iconMap = {
    success: '✓',
    error: '✕',
    warning: '⚠',
    info: 'ℹ',
  };

  toast.innerHTML = `
    <div style="display: flex; align-items: center; gap: 10px;">
      <span style="font-weight: bold; font-size: 18px;">${iconMap[type] || '•'}</span>
      <span>${message}</span>
    </div>
  `;

  document.body.appendChild(toast);

  setTimeout(() => {
    toast.style.animation = 'slideOutRight 0.3s ease forwards';
    setTimeout(() => toast.remove(), 300);
  }, duration);
}

/**
 * Auto-trigger toast from Laravel flash messages
 */
function initFlashMessages() {
  const successMessage = document.querySelector('[data-flash-success]');
  const errorMessage = document.querySelector('[data-flash-error]');
  const warningMessage = document.querySelector('[data-flash-warning]');

  if (successMessage) showToast(successMessage.textContent, 'success');
  if (errorMessage) showToast(errorMessage.textContent, 'error');
  if (warningMessage) showToast(warningMessage.textContent, 'warning');
}

// ============================================================================
// ALPINE.JS COMPONENTS
// ============================================================================

/**
 * Alpine.js component: Search patients (live search)
 * Usage: <input x-data="searchPatients()" x-model="query" @input="search()">
 */
window.searchPatients = function() {
  return {
    query: '',
    results: [],
    loading: false,
    showResults: false,

    async search() {
      if (this.query.length < 2) {
        this.results = [];
        this.showResults = false;
        return;
      }

      this.loading = true;
      try {
        const response = await medicalFetch(`/patients/search?q=${encodeURIComponent(this.query)}`);
        this.results = await response.json();
        this.showResults = this.results.length > 0;
      } catch (error) {
        console.error('Search error:', error);
        this.results = [];
        this.showResults = false;
      } finally {
        this.loading = false;
      }
    },

    selectPatient(patient) {
      this.query = patient.name;
      this.showResults = false;
      // Store patient ID in hidden input if present
      const input = document.querySelector('input[name="patient_id"]');
      if (input) input.value = patient.id;
    },

    clearSearch() {
      this.query = '';
      this.results = [];
      this.showResults = false;
    },
  };
};

/**
 * Alpine.js component: Appointment status change (sequence: changerStatut)
 * Usage: <div x-data="rdvActions({{ $rdv->id }})">
 */
window.rdvActions = function(rdvId) {
  return {
    async changerStatut(statut) {
      if (!confirm(`Êtes-vous sûr de vouloir changer le statut à "${statut}" ?`)) {
        return;
      }

      try {
        const response = await medicalFetch(`/rendez-vous/${rdvId}/statut`, {
          method: 'PATCH',
          body: JSON.stringify({ statut }),
        });

        const data = await response.json();
        showToast(`Statut changé à ${statut}`, 'success');
        
        // Refresh after 1 second
        setTimeout(() => location.reload(), 1000);
      } catch (error) {
        console.error('Status change error:', error);
      }
    },

    async supprimerRdv() {
      if (!confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?')) {
        return;
      }

      try {
        await medicalFetch(`/rendez-vous/${rdvId}`, {
          method: 'DELETE',
        });

        showToast('Rendez-vous supprimé', 'success');
        setTimeout(() => window.history.back(), 1000);
      } catch (error) {
        console.error('Delete error:', error);
      }
    },
  };
};

/**
 * Alpine.js component: Dynamic medications list (Use Case: ajouter médicaments)
 * Usage: <div x-data="ordonnanceForm()">
 */
window.ordonnanceForm = function() {
  return {
    medications: [
      { nom: '', dosage: '', duree: '', instructions: '' }
    ],

    ajouter() {
      this.medications.push({
        nom: '',
        dosage: '',
        duree: '',
        instructions: ''
      });
      this.updateJSON();
    },

    supprimer(index) {
      if (this.medications.length <= 1) {
        showToast('Au moins un médicament est requis', 'warning');
        return;
      }
      this.medications.splice(index, 1);
      this.updateJSON();
    },

    updateJSON() {
      // Update hidden input with JSON
      const input = document.querySelector('input[name="medicaments"]');
      if (input) {
        input.value = JSON.stringify(this.medications);
      }
    },

    getMedicamentsJSON() {
      return JSON.stringify(this.medications);
    },
  };
};

/**
 * Alpine.js component: Multi-step appointment form
 * Usage: <form x-data="appointmentForm()">
 */
window.appointmentForm = function() {
  return {
    currentStep: 1,
    availabilities: [],
    formData: {
      medecin_id: '',
      patient_id: '',
      date: '',
      time: '',
      motif: ''
    },

    nextStep() {
      if (this.validateStep()) {
        this.currentStep++;
      }
    },

    previousStep() {
      this.currentStep--;
    },

    validateStep() {
      switch(this.currentStep) {
        case 1:
          if (!this.formData.medecin_id || !this.formData.patient_id) {
            showToast('Veuillez sélectionner un médecin et un patient', 'warning');
            return false;
          }
          break;
        case 2:
          if (!this.formData.date) {
            showToast('Veuillez sélectionner une date', 'warning');
            return false;
          }
          this.loadTimeSlots();
          break;
        case 3:
          if (!this.formData.time) {
            showToast('Veuillez sélectionner un créneau horaire', 'warning');
            return false;
          }
          break;
        case 4:
          if (!this.formData.motif) {
            showToast('Veuillez décrire le motif de la consultation', 'warning');
            return false;
          }
          break;
      }
      return true;
    },

    async loadTimeSlots() {
      if (!this.formData.medecin_id || !this.formData.date) return;

      try {
        const response = await medicalFetch(
          `/rendez-vous/available-times?medecin_id=${this.formData.medecin_id}&date=${this.formData.date}`
        );
        const data = await response.json();
        this.availabilities = data.times || [];
        
        if (this.availabilities.length === 0) {
          showToast('Aucun créneau disponible pour cette date', 'warning');
        }
      } catch (error) {
        console.error('Time slots error:', error);
      }
    },

    getMedecinName() {
      // This would be populated from data passed to the component
      return 'Médecin';
    },

    getPatientName() {
      // This would be populated from data passed to the component
      return 'Patient';
    },
  };
};

/**
 * Alpine.js component: Consultation form with patient search
 */
window.consultationForm = function() {
  return {
    selectedPatient: null,
    selectedPatientId: '',

    selectPatient(patient) {
      this.selectedPatient = patient;
      this.selectedPatientId = patient.id;
    },
  };
};

// ============================================================================
// FULLCALENDAR INTEGRATION
// ============================================================================

/**
 * Initialize FullCalendar for appointment management
 * @param {HTMLElement} element - Calendar container
 */
function initCalendar(element) {
  if (!element) {
    console.warn('Calendar element not found');
    return;
  }

  const calendar = new Calendar(element, {
    plugins: [dayGridPlugin, timeGridPlugin],
    initialView: 'dayGridMonth',
    locale: frLocale,
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay',
    },
    events: async function(info, successCallback, failureCallback) {
      try {
        const response = await medicalFetch('/rendez-vous/agenda');
        const events = await response.json();

        const colorMap = {
          planifié: '#3b82f6',
          confirmé: '#10b981',
          annulé: '#ef4444',
          terminé: '#6b7280',
        };

        const coloredEvents = events.map(event => ({
          ...event,
          backgroundColor: colorMap[event.statut] || '#3b82f6',
          borderColor: colorMap[event.statut] || '#3b82f6',
        }));

        successCallback(coloredEvents);
      } catch (error) {
        console.error('Calendar events error:', error);
        failureCallback(error);
      }
    },
    eventClick: function(info) {
      showEventModal(info.event);
    },
    dateClick: function(info) {
      // Optional: Open create appointment for clicked date
      // window.location.href = `/rendez-vous/create?date=${info.dateStr}`;
    },
  });

  calendar.render();
  return calendar;
}

/**
 * Show modal with appointment details
 */
function showEventModal(event) {
  const modal = document.createElement('div');
  modal.className = 'modal-overlay';
  modal.innerHTML = `
    <div class="modal animate-slide-in-up">
      <div class="modal-header">
        <h3 class="modal-title">${event.title || 'Rendez-vous'}</h3>
        <button class="modal-close" onclick="this.closest('.modal-overlay').remove()">✕</button>
      </div>
      <div class="modal-body">
        <p><strong>Date:</strong> ${event.start?.toLocaleString('fr-FR') || 'N/A'}</p>
        <p><strong>Statut:</strong> <span class="badge badge-${event.extendedProps?.statut || 'planifie'}">${event.extendedProps?.statut || 'Planifié'}</span></p>
        <p><strong>Patient:</strong> ${event.extendedProps?.patient || 'N/A'}</p>
        <p><strong>Médecin:</strong> ${event.extendedProps?.medecin || 'N/A'}</p>
        <p><strong>Motif:</strong> ${event.extendedProps?.motif || 'Non spécifié'}</p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" onclick="this.closest('.modal-overlay').remove()">Fermer</button>
        <a href="/rendez-vous/${event.id}/edit" class="btn btn-primary">Modifier</a>
      </div>
    </div>
  `;
  document.body.appendChild(modal);
}

// ============================================================================
// CHART.JS INTEGRATION
// ============================================================================

/**
 * Initialize consultations chart (line chart, 12 months)
 * @param {HTMLElement} element - Chart canvas element
 * @param {Array} data - Monthly consultation data
 */
function initConsultationsChart(element, data) {
  if (typeof Chart === 'undefined' || !element) {
    console.warn('Chart.js not available or element not found');
    return;
  }

  const ctx = element.getContext('2d');
  const gradient = ctx.createLinearGradient(0, 0, 0, 300);
  gradient.addColorStop(0, 'rgba(30, 64, 175, 0.3)');
  gradient.addColorStop(1, 'rgba(30, 64, 175, 0.01)');

  return new Chart(ctx, {
    type: 'line',
    data: {
      labels: data.map(d => d.month),
      datasets: [{
        label: 'Consultations',
        data: data.map(d => d.count),
        borderColor: '#1e40af',
        backgroundColor: gradient,
        borderWidth: 2,
        fill: true,
        tension: 0.4,
        pointRadius: 4,
        pointBackgroundColor: '#1e40af',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointHoverRadius: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: {
          display: false
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(0, 0, 0, 0.05)'
          }
        },
        x: {
          grid: {
            display: false
          }
        }
      }
    }
  });
}

/**
 * Initialize appointment status doughnut chart
 * @param {HTMLElement} element - Chart canvas element
 * @param {Object} data - Status counts {planifie, confirme, annule, termine}
 */
function initRdvStatusChart(element, data) {
  if (typeof Chart === 'undefined' || !element) {
    console.warn('Chart.js not available or element not found');
    return;
  }

  const ctx = element.getContext('2d');

  return new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Planifiés', 'Confirmés', 'Annulés', 'Terminés'],
      datasets: [{
        data: [
          data.planifie || 0,
          data.confirme || 0,
          data.annule || 0,
          data.termine || 0
        ],
        backgroundColor: [
          '#3b82f6', // Blue - Planifié
          '#10b981', // Green - Confirmé
          '#ef4444', // Red - Annulé
          '#6b7280'  // Gray - Terminé
        ],
        borderColor: '#fff',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: {
          position: 'bottom'
        }
      }
    }
  });
}

/**
 * Initialize patients by specialty bar chart
 * @param {HTMLElement} element - Chart canvas element
 * @param {Array} data - {specialty, count}
 */
function initPatientsChart(element, data) {
  if (typeof Chart === 'undefined' || !element) {
    console.warn('Chart.js not available or element not found');
    return;
  }

  const ctx = element.getContext('2d');

  return new Chart(ctx, {
    type: 'bar',
    data: {
      labels: data.map(d => d.specialty),
      datasets: [{
        label: 'Patients',
        data: data.map(d => d.count),
        backgroundColor: '#1e40af',
        borderColor: '#1d3a8a',
        borderWidth: 1,
        borderRadius: 4
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: {
          display: false
        }
      },
      scales: {
        x: {
          beginAtZero: true,
          grid: {
            color: 'rgba(0, 0, 0, 0.05)'
          }
        },
        y: {
          grid: {
            display: false
          }
        }
      }
    }
  });
}

// ============================================================================
// MOBILE SIDEBAR TOGGLE
// ============================================================================

/**
 * Initialize mobile sidebar toggle
 */
function initMobileSidebar() {
  const menuToggle = document.getElementById('mobile-menu-toggle');
  const sidebar = document.querySelector('.sidebar') || document.querySelector('aside');

  if (!menuToggle || !sidebar) {
    return;
  }

  menuToggle.addEventListener('click', (e) => {
    e.stopPropagation();
    sidebar.classList.toggle('open');
  });

  // Close sidebar when clicking outside
  document.addEventListener('click', (e) => {
    if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
      sidebar.classList.remove('open');
    }
  });

  // Close sidebar when pressing Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      sidebar.classList.remove('open');
    }
  });
}

// ============================================================================
// FORM ENHANCEMENTS
// ============================================================================

/**
 * Add loading state to form submit button
 */
function initFormLoading() {
  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function() {
      const submitBtn = this.querySelector('button[type="submit"]');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Veuillez patienter...';
        const originalText = submitBtn.textContent;
      }
    });
  });
}

/**
 * Initialize form validation
 */
function initFormValidation() {
  document.querySelectorAll('.form-control').forEach(input => {
    input.addEventListener('blur', function() {
      if (this.hasAttribute('required') && !this.value.trim()) {
        this.classList.add('is-invalid');
      } else {
        this.classList.remove('is-invalid');
      }
    });
  });
}

// ============================================================================
// DOM CONTENT LOADED INITIALIZATION
// ============================================================================

document.addEventListener('DOMContentLoaded', function() {
  // Initialize flash messages
  initFlashMessages();

  // Initialize mobile sidebar
  initMobileSidebar();

  // Initialize form enhancements
  initFormLoading();
  initFormValidation();

  // Initialize calendar if present
  const calendarElement = document.getElementById('calendar');
  if (calendarElement) {
    initCalendar(calendarElement);
  }

  // Initialize charts if present
  const consultationsChartElement = document.getElementById('consultationsChart');
  if (consultationsChartElement) {
    // Data should be passed from server
    const data = window.consultationsChartData || [];
    initConsultationsChart(consultationsChartElement, data);
  }

  const rdvStatusChartElement = document.getElementById('rdvStatusChart');
  if (rdvStatusChartElement) {
    const data = window.rdvStatusData || {};
    initRdvStatusChart(rdvStatusChartElement, data);
  }

  const patientsChartElement = document.getElementById('patientsChart');
  if (patientsChartElement) {
    const data = window.patientsData || [];
    initPatientsChart(patientsChartElement, data);
  }

  // Log initialization
  console.log('Medical.js initialized successfully');
});

// ============================================================================
// GLOBAL ERROR HANDLER
// ============================================================================

window.addEventListener('error', function(event) {
  console.error('Global error:', event.error);
  showToast('Une erreur est survenue', 'error');
});

window.addEventListener('unhandledrejection', function(event) {
  console.error('Unhandled rejection:', event.reason);
  showToast('Une erreur est survenue', 'error');
});

// ============================================================================
// EXPORT FOR USE IN OTHER MODULES
// ============================================================================

if (typeof module !== 'undefined' && module.exports) {
  module.exports = {
    getCsrfToken,
    medicalFetch,
    showToast,
    initFlashMessages,
    searchPatients: window.searchPatients,
    rdvActions: window.rdvActions,
    ordonnanceForm: window.ordonnanceForm,
    appointmentForm: window.appointmentForm,
    consultationForm: window.consultationForm,
    initCalendar,
    showEventModal,
    initConsultationsChart,
    initRdvStatusChart,
    initPatientsChart,
    initMobileSidebar,
    initFormLoading,
    initFormValidation,
  };
}
