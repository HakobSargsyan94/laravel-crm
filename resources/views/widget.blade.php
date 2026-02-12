<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Feedback Widget</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@300;400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/widget.css', 'resources/js/app.js'])
</head>
<body>
    <section class="widget">
        <h1>Request a callback</h1>
        <p>Send your question and a manager will reply as soon as possible.</p>

        <div class="message success" id="successMessage">Your request has been sent.</div>
        <div class="message error" id="errorMessage"></div>

        <form id="ticketForm">
            <div class="field">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" required>
            </div>
            <div class="field">
                <label for="phone">Phone (E.164)</label>
                <input id="phone" name="phone" type="tel" placeholder="+1234567890" required>
            </div>
            <div class="field">
                <label for="subject">Subject</label>
                <input id="subject" name="subject" type="text" required>
            </div>
            <div class="field">
                <label for="body">Message</label>
                <textarea id="body" name="body" required></textarea>
            </div>
            <div class="field">
                <label for="attachments">Attachments (optional)</label>
                <input id="attachments" name="attachments[]" type="file" multiple>
                <span class="hint">Max 10 MB per file.</span>
            </div>
            <div class="actions">
                <button type="submit" id="submitButton">Send request</button>
                <span class="hint" id="statusHint"></span>
            </div>
        </form>
    </section>

    <script>
        const form = document.getElementById('ticketForm');
        const submitButton = document.getElementById('submitButton');
        const statusHint = document.getElementById('statusHint');
        const successMessage = document.getElementById('successMessage');
        const errorMessage = document.getElementById('errorMessage');

        const setStatus = (text) => {
            statusHint.textContent = text;
        };

        const showMessage = (element, text) => {
            element.textContent = text;
            element.style.display = 'block';
        };

        const hideMessages = () => {
            successMessage.style.display = 'none';
            errorMessage.style.display = 'none';
            errorMessage.textContent = '';
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            hideMessages();
            setStatus('Sending...');
            submitButton.disabled = true;

            const formData = new FormData(form);

            try {
                const response = await fetch('/api/tickets', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: formData,
                });

                if (response.ok) {
                    form.reset();
                    showMessage(successMessage, 'Your request has been sent.');
                } else {
                    const data = await response.json();
                    const errors = data.errors ? Object.values(data.errors).flat().join(' ') : data.message;
                    showMessage(errorMessage, errors || 'Something went wrong.');
                }
            } catch (error) {
                showMessage(errorMessage, 'Network error. Please try again.');
            } finally {
                submitButton.disabled = false;
                setStatus('');
            }
        });
    </script>
</body>
</html>
