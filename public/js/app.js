document.addEventListener('DOMContentLoaded', () => {
    const vehicleBrand = document.querySelector('#vehicle-brand');
    const vehicleModel = document.querySelector('#vehicle-model');
    if (vehicleBrand && vehicleModel) {
        const models = {
            'BMW': ['Seria 5', 'Seria 3', 'X5'],
            'Mercedes-Benz': ['GLE', 'C-Class', 'E-Class'],
            'Audi': ['A6', 'A4', 'Q5'],
            'Volkswagen': ['Golf 8', 'Passat', 'Tiguan'],
            'Škoda': ['Superb', 'Octavia', 'Kodiaq'],
            'Toyota': ['RAV4', 'Corolla', 'Camry']
        };
        const selectedModel = vehicleModel.dataset.selected || '';

        const updateModels = () => {
            const options = models[vehicleBrand.value] || [];
            vehicleModel.innerHTML = '';
            options.forEach(model => {
                const option = document.createElement('option');
                option.value = model;
                option.textContent = model;
                option.selected = model === selectedModel;
                vehicleModel.appendChild(option);
            });
        };

        vehicleBrand.addEventListener('change', updateModels);
        updateModels();
    }

    const toggle = document.querySelector('.menu-toggle');
    const links = document.querySelector('.nav-links');
    if (toggle && links) {
        toggle.addEventListener('click', () => {
            const open = links.classList.toggle('open');
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    const start = document.querySelector('input[name="start_date"]');
    const end = document.querySelector('input[name="end_date"]');
    if (start && end) {
        start.addEventListener('change', () => {
            if (start.value) {
                const next = new Date(start.value);
                next.setDate(next.getDate() + 1);
                end.min = next.toISOString().slice(0, 10);
                if (!end.value || end.value < end.min) end.value = end.min;
            }
        });
    }

    document.querySelectorAll('.alert.success').forEach(alert => {
        window.setTimeout(() => alert.remove(), 5000);
    });
});
