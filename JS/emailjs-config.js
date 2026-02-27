/**
 * EmailJS Configuration for Movie Mania
 * 
 * SETUP INSTRUCTIONS:
 * 1. Go to https://www.emailjs.com/ and create a free account
 * 2. Add an Email Service (Gmail, Outlook, etc.)
 * 3. Create a template named "Booking Confirmation" with these variables:
 *    - to_name, to_email, movie_name, booking_date, show_time
 *    - theatre, location, seats, amount, booking_id
 * 4. Replace the values below with your EmailJS credentials
 */

const EmailJSConfig = {
    // Replace these with your EmailJS credentials
    publicKey: 'YOUR_PUBLIC_KEY', // Get from EmailJS Dashboard > Account > Public Key
    serviceId: 'YOUR_SERVICE_ID', // Get from Email Services page
    templateId: 'YOUR_TEMPLATE_ID', // Get from Email Templates page

    // Check if EmailJS is configured
    isConfigured: function () {
        return this.publicKey !== 'YOUR_PUBLIC_KEY' &&
            this.serviceId !== 'YOUR_SERVICE_ID' &&
            this.templateId !== 'YOUR_TEMPLATE_ID';
    }
};

/**
 * Send booking confirmation email
 * @param {Object} bookingData - Booking details
 * @returns {Promise}
 */
async function sendBookingConfirmationEmail(bookingData) {
    if (!EmailJSConfig.isConfigured()) {
        console.log('EmailJS not configured. Skipping email...');
        return Promise.resolve({ status: 'skipped', message: 'EmailJS not configured' });
    }

    // Initialize EmailJS
    emailjs.init(EmailJSConfig.publicKey);

    const templateParams = {
        to_name: bookingData.userName,
        to_email: bookingData.userEmail,
        movie_name: bookingData.movie,
        booking_date: bookingData.date,
        show_time: bookingData.showTime,
        theatre: bookingData.theatre,
        location: bookingData.location,
        seats: bookingData.seats,
        amount: bookingData.amount,
        booking_id: bookingData.bookingId,
        reply_to: bookingData.userEmail
    };

    try {
        const response = await emailjs.send(
            EmailJSConfig.serviceId,
            EmailJSConfig.templateId,
            templateParams
        );
        console.log('Booking confirmation email sent!', response);
        return { status: 'success', response };
    } catch (error) {
        console.error('Failed to send email:', error);
        return { status: 'error', error };
    }
}
