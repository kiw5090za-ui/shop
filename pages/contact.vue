<template>
    <div class="contact-page">
        <h1>Contact Us</h1>
        <form @submit.prevent="submitForm">
            <div>
                <label for="name">Name:</label>
                <input id="name" v-model="form.name" required />
            </div>
            <div>
                <label for="email">Email:</label>
                <input id="email" type="email" v-model="form.email" required />
            </div>
            <div>
                <label for="message">Message:</label>
                <textarea id="message" v-model="form.message" required></textarea>
            </div>
            <button type="submit">Send</button>
        </form>
        <div v-if="submitted" class="success-message">
            Thank you for contacting us!
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            form: {
                name: '',
                email: '',
                message: ''
            },
            submitted: false
        }
    },
    methods: {
        submitForm() {
            // You can add API call here
            this.submitted = true
        }
    }
}
</script>

<style scoped>
.contact-page {
    max-width: 500px;
    margin: 40px auto;
    padding: 24px;
    border: 1px solid #4A90E2;
    border-radius: 12px;
    background: linear-gradient(135deg, #e3f0ff 0%, #f9f9f9 100%);
    box-shadow: 0 4px 16px rgba(245, 242, 242, 0.08);
}
.contact-page h1 {
    margin-bottom: 24px;
    color: #357ABD;
    text-align: center;
    font-weight: 700;
    letter-spacing: 1px;
}
.contact-page form > div {
    margin-bottom: 16px;
}
.contact-page label {
    display: block;
    margin-bottom: 4px;
    color: #357ABD;
    font-weight: 500;
}
.contact-page input,
.contact-page textarea {
    width: 100%;
    padding: 10px;
    box-sizing: border-box;
    border: 1px solid #B0C4DE;
    border-radius: 6px;
    background: #fff;
    font-size: 16px;
    transition: border-color 0.2s;
}
.contact-page input:focus,
.contact-page textarea:focus {
    border-color: #4A90E2;
    outline: none;
}
.contact-page button[type="submit"] {
    background: linear-gradient(90deg, #4A90E2 0%, #357ABD 100%);
    color: #fff;
    border: none;
    padding: 12px 32px;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(74,144,226,0.12);
    transition: background 0.2s;
}
.contact-page button[type="submit"]:hover {
    background: linear-gradient(90deg, #357ABD 0%, #4A90E2 100%);
}
.success-message {
    margin-top: 20px;
    color: #27ae60;
    background: #eafaf1;
    border: 1px solid #27ae60;
    border-radius: 6px;
    padding: 12px;
    text-align: center;
    font-weight: 500;
}
</style>