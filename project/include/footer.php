        <footer class="p-3 bg-dark text-light">
            <p class="mb-0">Мой Не Сам</p>
            <p>Сделано в качестве демонстрационного экзамена</p>
        </footer>
    </main>
    <script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            'use strict'

            const forms = document.querySelectorAll('.needs-validation')

            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
</body>
</html>
