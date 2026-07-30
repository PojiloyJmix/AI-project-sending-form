document.addEventListener('DOMContentLoaded', () => {
    console.log(100);
    console.log('FILE:', import.meta.url);

    document.getElementById('contactForm').onsubmit = async (e) => {
        e.preventDefault();

        const form = new FormData(e.target);
        const data = Object.fromEntries(form);

        const token = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content');


        const res = await fetch('/contact', {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify(data)

        });

        const json = await res.json();

        document.getElementById('result').innerText =
            json.message || json.error;
    }

});