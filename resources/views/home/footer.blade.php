<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
    © {{ date('Y') }} Shopaholic. Made with ❤️ & <a style="color:white;"href="https://laravel.com/" target="_blank">Laravel</a>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



<script>
document.addEventListener('click', function (e) {

    if (e.target.classList.contains('add-to-cart')) {

        let btn = e.target;
        let parent = btn.closest('div');
        let qty = btn.dataset.qty;

        btn.disabled = true;
        btn.innerText = 'Adding...';

        let data = {
            id: btn.dataset.id,
            sku: btn.dataset.sku,
            name: btn.dataset.name,
            price: btn.dataset.price,
            image: btn.dataset.image,
            quantity: qty
        };

        fetch("{{ route('add_to_cart') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {

                // Update cart count
                document.getElementById('cart-count').innerText = response.count;

                // Show toast
                let toast = new bootstrap.Toast(document.getElementById('cartToast'));
                toast.show();
            }

            btn.disabled = false;
            btn.innerText = 'Add to Cart';
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerText = 'Add to Cart';
            alert('Something went wrong');
        });
    }

});
</script>


</body>
</html>
