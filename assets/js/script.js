$(document).ready(function () {
    updateCartCount();

    $('.hamburger').click(function () {
        $('nav').toggleClass('active');
    });

    $('.add-to-cart').click(function () {
        var productId = $(this).data('id');
        $.ajax({
            url: 'cart.php',
            type: 'POST',
            data: { add_to_cart: 1, product_id: productId, quantity: 1 },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    updateCartCount();
                    showToast(response.message, 'success');
                } else {
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    } else {
                        showToast(response.message, 'error');
                    }
                }
            }
        });
    });

    $(document).on('click', '.update-qty', function () {
        var productId = $(this).data('id');
        var quantity = $(this).closest('td').find('.qty-input').val();
        updateCartItem(productId, quantity);
    });

    $(document).on('change', '.qty-input', function () {
        var productId = $(this).data('id');
        var quantity = $(this).val();
        updateCartItem(productId, quantity);
    });

    $(document).on('click', '.btn-remove', function () {
        var productId = $(this).data('id');
        if (confirm('Remove this item from cart?')) {
            $.ajax({
                url: 'cart.php',
                type: 'POST',
                data: { remove_from_cart: 1, product_id: productId },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        location.reload();
                    }
                }
            });
        }
    });
});

function updateCartItem(productId, quantity) {
    $.ajax({
        url: 'cart.php',
        type: 'POST',
        data: { update_cart: 1, product_id: productId, quantity: quantity },
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                location.reload();
            }
        }
    });
}

function updateCartCount() {
    $.ajax({
        url: 'cart.php',
        type: 'POST',
        data: { get_cart_count: 1 },
        dataType: 'json',
        success: function (response) {
            if (response.count !== undefined) {
                $('#cartCount').text(response.count);
            }
        }
    });
}

function showToast(message, type) {
    var bg = type === 'success' ? '#28a745' : '#dc3545';
    var toast = $('<div>').text(message).css({
        position: 'fixed',
        bottom: '20px',
        right: '20px',
        background: bg,
        color: '#fff',
        padding: '15px 25px',
        borderRadius: '5px',
        zIndex: 9999,
        fontSize: '14px',
        fontWeight: '500',
        boxShadow: '0 3px 10px rgba(0,0,0,0.2)'
    });
    $('body').append(toast);
    setTimeout(function () {
        toast.fadeOut(function () { $(this).remove(); });
    }, 3000);
}
