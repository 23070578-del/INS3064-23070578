(function ($) {
    'use strict';

    var searchTimer = null;
    var apiBase = 'api/';

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function showNotification(message, type) {
        var $notification = $('<div>', {
            class: 'ajax-notification ajax-notification--' + type,
            role: type === 'error' ? 'alert' : 'status'
        }).text(message);
        $('#ajax-notifications').append($notification);
        setTimeout(function () {
            $notification.fadeOut(300, function () {
                $notification.remove();
            });
        }, 4000);
    }

    function showLoading() {
        $('#loading-spinner').prop('hidden', false).stop(true, true).fadeIn(100);
    }

    function hideLoading() {
        $('#loading-spinner').stop(true, true).fadeOut(100, function () {
            $(this).prop('hidden', true);
        });
    }

    function ajaxRequest(options) {
        showLoading();
        var settings = $.extend({
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            dataType: 'json',
            cache: false
        }, options);

        settings.complete = function () {
            hideLoading();
            if (typeof options.complete === 'function') {
                options.complete.apply(this, arguments);
            }
        };

        return $.ajax(settings);
    }

    function parseError(xhr) {
        var response = xhr.responseJSON;
        if (!response) {
            try {
                response = JSON.parse(xhr.responseText);
            } catch (error) {
                return {
                    message: 'The server returned an invalid response.',
                    errors: {}
                };
            }
        }
        return {
            message: response.message || 'The request could not be completed.',
            errors: response.errors || {}
        };
    }

    function renderValidationErrors(errors) {
        var $container = $('#product-form-errors');
        $container.empty();
        if (!errors || Object.keys(errors).length === 0) {
            return;
        }
        var $list = $('<ul>');
        $.each(errors, function (field, message) {
            $list.append($('<li>').text(String(message)));
        });
        $container.append($list).show();
    }

    function renderProducts(products) {
        var $body = $('#product-table-body');
        $body.empty();
        $('#ajax-empty-state').prop('hidden', products.length !== 0);
        $('#ajax-product-table').prop('hidden', products.length === 0);

        $.each(products, function (_, product) {
            var id = String(product.id);
            var $row = $('<tr>', { 'data-product-id': id }).hide();
            var $imageCell = $('<td>');

            if (product.image_url) {
                var $image = $('<img>', {
                    class: 'product-thumbnail',
                    alt: String(product.name)
                }).attr('src', 'uploads/' + encodeURIComponent(String(product.image_url)));
                $imageCell.append($image);
            } else {
                $imageCell.append(
                    $('<span>', { class: 'product-thumbnail product-thumbnail--empty', 'aria-label': 'No image' }).text('—')
                );
            }

            var $productCell = $('<td>');
            var $title = $('<a>', {
                class: 'product-title',
                href: 'index.php?route=products&action=view&id=' + encodeURIComponent(id)
            }).text(String(product.name));
            $productCell.append($title, $('<span>', { class: 'product-subtitle' }).text('#' + id));

            var $priceCell = $('<td>', { class: 'price-cell' })
                .text(Number(product.price).toFixed(2));
            var $categoryCell = $('<td>');
            if (product.category_name) {
                $categoryCell.append($('<span>', { class: 'category-pill' }).text(String(product.category_name)));
            } else {
                $categoryCell.append($('<span>', { class: 'muted' }).text('Uncategorized'));
            }

            var $dateCell = $('<td>', { class: 'date-cell' }).text(String(product.created_at || ''));
            var $actionsCell = $('<td>');
            var $actions = $('<div>', { class: 'table-actions' });
            $actions.append(
                $('<a>', {
                    class: 'button button--small button--secondary',
                    href: 'index.php?route=products&action=edit&id=' + encodeURIComponent(id)
                }).text('Edit')
            );
            $actions.append(
                $('<button>', {
                    type: 'button',
                    class: 'button button--small button--danger delete-product',
                    'data-product-id': id
                }).text('Delete')
            );
            $actionsCell.append($actions);

            $row.append($imageCell, $productCell, $priceCell, $categoryCell, $dateCell, $actionsCell);
            $body.append($row);
            $row.fadeIn(200);
        });
    }

    function loadProducts() {
        var search = $('#search').val().trim();
        var categoryId = $('#category_id').val();
        var params = {};
        if (search !== '') {
            params.search = search;
        }
        if (categoryId !== '') {
            params.category_id = categoryId;
        }

        ajaxRequest({
            url: apiBase + 'products',
            method: 'GET',
            data: params
        }).done(function (response) {
            if (!response || response.success !== true || !Array.isArray(response.data)) {
                showNotification('The server returned invalid product data.', 'error');
                return;
            }
            renderProducts(response.data);
        }).fail(function (xhr) {
            var error = parseError(xhr);
            showNotification(error.message, 'error');
        });
    }

    function closeModal() {
        $('#product-modal').fadeOut(150, function () {
            $(this).prop('hidden', true);
        });
    }

    $(function () {
        $('#ajax-product-table').prop('hidden', false);
        loadProducts();

        $('#search').on('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(loadProducts, 300);
        });
        $('#category_id').on('change', loadProducts);

        $('#open-product-modal').on('click', function () {
            $('#product-form-errors').hide().empty();
            $('#ajax-product-form')[0].reset();
            $('#product-modal').prop('hidden', false).hide().fadeIn(150);
        });
        $('[data-close-modal]').on('click', closeModal);

        $('#ajax-product-form').on('submit', function (event) {
            event.preventDefault();
            var formData = new FormData(this);

            ajaxRequest({
                url: apiBase + 'products',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false
            }).done(function (response) {
                if (!response || response.success !== true) {
                    renderValidationErrors(response.errors || {});
                    showNotification(response.message || 'Product was not created.', 'error');
                    return;
                }
                closeModal();
                showNotification(response.message || 'Product created successfully.', 'success');
                loadProducts();
            }).fail(function (xhr) {
                var error = parseError(xhr);
                renderValidationErrors(error.errors);
                showNotification(error.message, 'error');
            });
        });

        $('#product-table-body').on('click', '.delete-product', function () {
            var id = $(this).attr('data-product-id');
            if (!window.confirm('Delete this product?')) {
                return;
            }
            var csrfToken = $('#ajax-product-form input[name="csrf_token"]').val();

            ajaxRequest({
                url: apiBase + 'products/' + encodeURIComponent(id),
                method: 'DELETE',
                data: JSON.stringify({ csrf_token: csrfToken }),
                contentType: 'application/json',
                processData: false
            }).done(function (response) {
                if (!response || response.success !== true) {
                    showNotification(response.message || 'Product was not deleted.', 'error');
                    return;
                }
                var $row = $('#product-table-body tr[data-product-id="' + escapeHtml(id) + '"]');
                $row.fadeOut(300, function () {
                    $(this).remove();
                    if ($('#product-table-body tr').length === 0) {
                        $('#ajax-product-table').prop('hidden', true);
                        $('#ajax-empty-state').prop('hidden', false);
                    }
                });
                showNotification(response.message || 'Product deleted successfully.', 'success');
            }).fail(function (xhr) {
                var error = parseError(xhr);
                showNotification(error.message, 'error');
            });
        });
    });
})(jQuery);
