// Function to save data to localStorage and navigate to the next page
function saveAndNavigate(page, data) {
    // Save the data to localStorage
    localStorage.setItem(page, JSON.stringify(data));

    // Navigate to the next page
    window.location.href = page;
}

// Function to get data from localStorage
function getData(page) {
    const data = localStorage.getItem(page);
    return data ? JSON.parse(data) : null;
}



// ------------- Page 2 - Personal Data & Shipping ----------------
if (document.getElementById('nextButton2')) {
    document.getElementById('nextButton2').addEventListener('click', function() {
        // Collect personal data (name, phone) from the form
        const personalData = {
            name: document.getElementById('name').value,
            phone: document.getElementById('phone').value
        };

        // Collect shipping data (country, address) from the form
        const shippingData = {
            country: document.getElementById('country').value,
            address: document.getElementById('address').value
        };

        // Combine personal and shipping data
        const allData = { personalData, shippingData };

        // Save the combined data in localStorage and navigate to the next page (page3.html)
        saveAndNavigate('payment.html', allData);
    });
}

// ------------- Page 3 - Shipping Method & Payment ----------------
if (document.getElementById('confirmButton')) {
    document.getElementById('confirmButton').addEventListener('click', function() {
        // Retrieve the data from page2.html (personal and shipping data)
        const page2Data = getData('checkout.html');

        // Collect shipping method and payment method from the form
        const shippingMethod = document.querySelector('input[name="shipping"]:checked').value;
        const paymentMethod = document.querySelector('input[name="payment"]:checked').value;

        // Combine all the data (order details, personal data, shipping data, and payment method)
        const orderSummary = {
            ...getData('page1.html'),  // Order details from page1.html
            ...page2Data.personalData,
            ...page2Data.shippingData,
            shippingMethod,
            paymentMethod
        };

        // Display the order confirmation message
        document.getElementById('confirmationMessage').style.display = 'block';
        
        // Optionally, log the order summary to the console
        console.log("Order Summary:", orderSummary);

        // Optionally, clear localStorage after order confirmation
        localStorage.clear();
    });
}
