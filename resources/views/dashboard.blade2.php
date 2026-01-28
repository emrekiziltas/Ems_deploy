<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Tabs -->
            <div class="mb-4 border-b border-gray-200">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" role="tablist">
                    <li class="mr-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 rounded-t-lg tab-button active" 
                                data-tab="employees" 
                                onclick="switchTab('employees')">
                            Employees
                        </button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 rounded-t-lg tab-button" 
                                data-tab="seminars" 
                                onclick="switchTab('seminars')">
                            Seminars
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Employees Tab -->
            <div id="employees-tab" class="tab-content">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Employees</h3>
                        <button onclick="toggleEmployeeForm()" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            <span id="employee-form-toggle-text">Add Employee</span>
                        </button>
                    </div>

                    <!-- Employee Form (Accordion) -->
                    <div id="employee-form-section" class="hidden mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <h4 class="text-md font-semibold mb-4" id="employeeFormTitle">Add New Employee</h4>
                        <form id="employeeForm" onsubmit="saveEmployee(event)">
                            <input type="hidden" id="employee_id">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Name *</label>
                                    <input type="text" id="employee_name" required
                                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Email *</label>
                                    <input type="email" id="employee_email" required
                                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Position</label>
                                    <input type="text" id="employee_position"
                                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Phone</label>
                                    <input type="text" id="employee_phone"
                                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                                </div>
                            </div>
                            <div class="flex justify-end gap-2 mt-4">
                                <button type="button" onclick="cancelEmployeeForm()"
                                        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                    Cancel
                                </button>
                                <button type="submit"
                                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Employee Table -->
                    <div id="employees-list" class="overflow-x-auto">
                        <!-- Employee list will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Seminars Tab -->
            <div id="seminars-tab" class="tab-content hidden">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Seminars</h3>
                        <button onclick="toggleSeminarForm()" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            <span id="seminar-form-toggle-text">Add Seminar</span>
                        </button>
                    </div>

                    <!-- Seminar Form (Accordion) -->
                    <div id="seminar-form-section" class="hidden mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <h4 class="text-md font-semibold mb-4" id="seminarFormTitle">Add New Seminar</h4>
                        <form id="seminarForm" onsubmit="saveSeminar(event)">
                            <input type="hidden" id="seminar_id">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Name *</label>
                                    <input type="text" id="seminar_name" required
                                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Date *</label>
                                    <input type="date" id="seminar_date" required
                                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                                    <textarea id="seminar_description" rows="3"
                                              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"></textarea>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2 mt-4">
                                <button type="button" onclick="cancelSeminarForm()"
                                        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                    Cancel
                                </button>
                                <button type="submit"
                                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Seminar Table -->
                    <div id="seminars-list" class="overflow-x-auto">
                        <!-- Seminar list will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab switching
        function switchTab(tab) {
            // Hide form sections when switching tabs
            document.getElementById('employee-form-section').classList.add('hidden');
            document.getElementById('seminar-form-section').classList.add('hidden');
            document.getElementById('employee-form-toggle-text').textContent = 'Add Employee';
            document.getElementById('seminar-form-toggle-text').textContent = 'Add Seminar';
            
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.tab-button').forEach(el => {
                el.classList.remove('active', 'border-blue-600', 'text-blue-600');
                el.classList.add('border-transparent', 'text-gray-500');
            });
            
            document.getElementById(tab + '-tab').classList.remove('hidden');
            const button = document.querySelector(`[data-tab="${tab}"]`);
            button.classList.add('active', 'border-blue-600', 'text-blue-600');
            button.classList.remove('border-transparent', 'text-gray-500');
            
            if (tab === 'employees') loadEmployees();
            else loadSeminars();
        }

        // Employee Form Toggle
        function toggleEmployeeForm() {
            const formSection = document.getElementById('employee-form-section');
            const toggleText = document.getElementById('employee-form-toggle-text');
            
            if (formSection.classList.contains('hidden')) {
                formSection.classList.remove('hidden');
                toggleText.textContent = 'Hide Form';
                document.getElementById('employeeFormTitle').textContent = 'Add New Employee';
                document.getElementById('employeeForm').reset();
                document.getElementById('employee_id').value = '';
                // Scroll to form
                formSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
                formSection.classList.add('hidden');
                toggleText.textContent = 'Add Employee';
            }
        }

        function cancelEmployeeForm() {
            document.getElementById('employee-form-section').classList.add('hidden');
            document.getElementById('employee-form-toggle-text').textContent = 'Add Employee';
            document.getElementById('employeeForm').reset();
        }

        // Seminar Form Toggle
        function toggleSeminarForm() {
            const formSection = document.getElementById('seminar-form-section');
            const toggleText = document.getElementById('seminar-form-toggle-text');
            
            if (formSection.classList.contains('hidden')) {
                formSection.classList.remove('hidden');
                toggleText.textContent = 'Hide Form';
                document.getElementById('seminarFormTitle').textContent = 'Add New Seminar';
                document.getElementById('seminarForm').reset();
                document.getElementById('seminar_id').value = '';
                // Scroll to form
                formSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
                formSection.classList.add('hidden');
                toggleText.textContent = 'Add Seminar';
            }
        }

        function cancelSeminarForm() {
            document.getElementById('seminar-form-section').classList.add('hidden');
            document.getElementById('seminar-form-toggle-text').textContent = 'Add Seminar';
            document.getElementById('seminarForm').reset();
        }

        // Load employees
        function loadEmployees() {
            fetch('/employees', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                let html = `
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Position</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                `;
                
                if (data.length === 0) {
                    html += '<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No employees found</td></tr>';
                } else {
                    data.forEach(employee => {
                        html += `
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">${employee.name}</td>
                                <td class="px-6 py-4 whitespace-nowrap">${employee.email}</td>
                                <td class="px-6 py-4 whitespace-nowrap">${employee.position || '-'}</td>
                                <td class="px-6 py-4 whitespace-nowrap">${employee.phone || '-'}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <button onclick="editEmployee(${employee.id})" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                    <button onclick="deleteEmployee(${employee.id})" class="text-red-600 hover:text-red-900">Delete</button>
                                </td>
                            </tr>
                        `;
                    });
                }
                
                html += '</tbody></table>';
                document.getElementById('employees-list').innerHTML = html;
            })
            .catch(error => {
                console.error('Error loading employees:', error);
            });
        }

        // Load seminars
        function loadSeminars() {
            fetch('/seminars', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                let html = `
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                `;
                
                if (data.length === 0) {
                    html += '<tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">No seminars found</td></tr>';
                } else {
                    data.forEach(seminar => {
                        html += `
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">${seminar.name}</td>
                                <td class="px-6 py-4">${seminar.description || '-'}</td>
                                <td class="px-6 py-4 whitespace-nowrap">${seminar.date}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <button onclick="editSeminar(${seminar.id})" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                    <button onclick="deleteSeminar(${seminar.id})" class="text-red-600 hover:text-red-900">Delete</button>
                                </td>
                            </tr>
                        `;
                    });
                }
                
                html += '</tbody></table>';
                document.getElementById('seminars-list').innerHTML = html;
            })
            .catch(error => {
                console.error('Error loading seminars:', error);
            });
        }

        // Edit Employee
        function editEmployee(id) {
            fetch(`/employees/${id}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(employee => {
                document.getElementById('employee_id').value = employee.id;
                document.getElementById('employee_name').value = employee.name;
                document.getElementById('employee_email').value = employee.email;
                document.getElementById('employee_position').value = employee.position || '';
                document.getElementById('employee_phone').value = employee.phone || '';
                document.getElementById('employeeFormTitle').textContent = 'Edit Employee';
                document.getElementById('employee-form-section').classList.remove('hidden');
                document.getElementById('employee-form-toggle-text').textContent = 'Hide Form';
                // Scroll to form
                document.getElementById('employee-form-section').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            })
            .catch(error => {
                console.error('Error loading employee:', error);
                alert('Error loading employee data');
            });
        }

        function saveEmployee(event) {
            event.preventDefault();
            const id = document.getElementById('employee_id').value;
            const data = {
                name: document.getElementById('employee_name').value,
                email: document.getElementById('employee_email').value,
                position: document.getElementById('employee_position').value,
                phone: document.getElementById('employee_phone').value,
            };

            const url = id ? `/employees/${id}` : '/employees';
            const method = id ? 'PUT' : 'POST';

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(() => {
                cancelEmployeeForm();
                loadEmployees();
            })
            .catch(error => {
                console.error('Error saving employee:', error);
                alert('Error saving employee: ' + (error.message || 'Unknown error'));
            });
        }

        function deleteEmployee(id) {
            if (!confirm('Are you sure you want to delete this employee?')) return;
            
            fetch(`/employees/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Delete failed');
                return response.json();
            })
            .then(() => loadEmployees())
            .catch(error => {
                console.error('Error deleting employee:', error);
                alert('Error deleting employee');
            });
        }

        // Edit Seminar
        function editSeminar(id) {
            fetch(`/seminars/${id}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(seminar => {
                document.getElementById('seminar_id').value = seminar.id;
                document.getElementById('seminar_name').value = seminar.name;
                document.getElementById('seminar_description').value = seminar.description || '';
                document.getElementById('seminar_date').value = seminar.date;
                document.getElementById('seminarFormTitle').textContent = 'Edit Seminar';
                document.getElementById('seminar-form-section').classList.remove('hidden');
                document.getElementById('seminar-form-toggle-text').textContent = 'Hide Form';
                // Scroll to form
                document.getElementById('seminar-form-section').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            })
            .catch(error => {
                console.error('Error loading seminar:', error);
                alert('Error loading seminar data');
            });
        }

        function saveSeminar(event) {
            event.preventDefault();
            const id = document.getElementById('seminar_id').value;
            const data = {
                name: document.getElementById('seminar_name').value,
                description: document.getElementById('seminar_description').value,
                date: document.getElementById('seminar_date').value,
            };

            const url = id ? `/seminars/${id}` : '/seminars';
            const method = id ? 'PUT' : 'POST';

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(() => {
                cancelSeminarForm();
                loadSeminars();
            })
            .catch(error => {
                console.error('Error saving seminar:', error);
                alert('Error saving seminar: ' + (error.message || 'Unknown error'));
            });
        }

        function deleteSeminar(id) {
            if (!confirm('Are you sure you want to delete this seminar?')) return;
            
            fetch(`/seminars/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Delete failed');
                return response.json();
            })
            .then(() => loadSeminars())
            .catch(error => {
                console.error('Error deleting seminar:', error);
                alert('Error deleting seminar');
            });
        }

        // Load employees on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadEmployees();
        });
    </script>
</x-app-layout>