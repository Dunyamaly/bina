document.addEventListener('DOMContentLoaded', function() {
    const favoriteIcons = document.querySelectorAll('.favorite-icon');
    let basket = JSON.parse(localStorage.getItem('basket')) || [];

    favoriteIcons.forEach(icon => {
        icon.addEventListener('click', function(e) {
            e.preventDefault();
            const propertyId = this.dataset.id;
            const heart = this.querySelector('i');

            if (basket.includes(propertyId)) {
                basket = basket.filter(id => id !== propertyId);
                heart.classList.remove('fa-solid');
                heart.classList.add('fa-regular');
            } else {
                basket.push(propertyId);
                heart.classList.remove('fa-regular');
                heart.classList.add('fa-solid');
            }

            localStorage.setItem('basket', JSON.stringify(basket));
            console.log(basket); // basket-dəki id-lər
        });
    });
});
