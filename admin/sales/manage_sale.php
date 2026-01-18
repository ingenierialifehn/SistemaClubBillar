<style>
    .pos-container {
        height: 54em;
        display: flex;
        gap: 1rem;
    }

    .menu-section {
        width: 65%;
        height: 100%;
        overflow: auto;
    }

    .order-section {
        width: 35%;
        height: 100%;
        overflow: auto;
    }

    .category-tabs {
        height: 4em !important;
        overflow: auto;
        display: flex;
        gap: 0.5rem;
        padding: 0.5rem;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    .menu-items {
        height: 40em !important;
        overflow: auto;
    }

    .menu-items.empty-data {
        width: 100%;
        align-items: center;
        justify-content: center;
        display: flex;
    }

    .menu-items.empty-data:after {
        content: 'La categoría seleccionada aún no tiene elementos disponibles.';
        color: #9ca3af;
        font-size: 1.2em;
        font-style: italic;
    }

    .order-items-holder {
        max-height: 38em;
        overflow: auto;
        position: relative;
    }

    .order-items-header {
        position: sticky !important;
        top: 0;
        z-index: 10;
    }

    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }
    
    .category-btn {
        transition: all 0.3s ease;
        border-radius: 20px;
        padding: 0.5rem 1rem;
        font-weight: 500;
        white-space: nowrap;
    }
    
    .category-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(13, 80, 22, 0.2);
    }
    
    .category-btn.active {
        background: linear-gradient(135deg, #0d5016 0%, #06280a 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(13, 80, 22, 0.3);
    }
    
    .menu-item-btn {
        transition: all 0.3s ease;
        border-radius: 12px;
        padding: 1rem;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 2px solid #e5e7eb;
        font-weight: 500;
    }
    
    .menu-item-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(13, 80, 22, 0.15);
        border-color: #0d5016;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    }
    
    .order-item {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-radius: 8px;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .order-item:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    
    .field-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    
    .total-display {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border: 2px solid #0d5016;
        border-radius: 8px;
        padding: 0.75rem;
        font-weight: 700;
        color: #0d5016;
    }
    
    .checkout-btn {
        background: linear-gradient(135deg, #0d5016 0%, #06280a 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .checkout-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 80, 22, 0.3);
    }

    /* Responsive POS Styles */
    @media (max-width: 991px) {
        .pos-container {
            flex-direction: column;
            height: auto !important;
        }
        .menu-section {
            width: 100%;
            height: auto;
            margin-bottom: 20px;
        }
        .order-section {
            width: 100%;
            height: auto;
        }
        .menu-items {
            height: auto !important;
            max-height: 500px;
        }
        .order-items-holder {
            max-height: 300px;
        }
        .category-tabs {
            flex-wrap: nowrap;
             -webkit-overflow-scrolling: touch;
        }
    }
</style>

<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-billiard-green to-billiard-dark rounded-xl p-6 text-white shadow-lg">
        <h1 class="text-3xl font-bold mb-2">
            <i class="fas fa-cash-register mr-3 text-yellow-400"></i>
            Punto de Ventas - POS
        </h1>
        <p class="text-green-200">Gestiona tus órdenes de forma rápida y eficiente</p>
    </div>

    <!-- Main POS Card -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <form action="" id="sales-form">
            <input type="hidden" name="total_amount" value="0">
            <input type="hidden" name="order_id" id="order_id">
            <input type="hidden" name="status" value="0">
            


            <!-- POS Container -->
            <div class="pos-container">
                <!-- Menu Section -->
                <div class="menu-section">
                    <!-- Categories -->
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-layer-group mr-2 text-billiard-green"></i>
                            Categorías
                        </h3>
                        <div class="category-tabs">
                            <button class="category-btn active" 
                                    type="button" 
                                    data-id='all'>
                                Todos
                            </button>
                            <?php
                            $categories = $conn->query("SELECT * FROM `category_list` where  delete_flag = 0 and `status` = 1 order by `name` asc");
                            while ($row = $categories->fetch_assoc()) :
                            ?>
                                <button class="category-btn bg-white border-2 border-gray-200 text-gray-700" 
                                        type="button" 
                                        data-id='<?= $row['id'] ?>'>
                                    <?= $row['name'] ?>
                                </button>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <!-- Menu Items -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-hamburger mr-2 text-billiard-green"></i>
                            Productos
                        </h3>
                        <div class="menu-items">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                <?php
                                $menus = $conn->query("SELECT * FROM `menu_list` where  delete_flag = 0 and `status` = 1  AND `stock` >= 0 order by `name` asc");
                                while ($row = $menus->fetch_assoc()) :
                                ?>
                                    <div class="menu-item" 
                                         data-cat-id='<?= $row['category_id'] ?>'>
                                        <button class="menu-item-btn w-full text-left" 
                                                type="button" 
                                                data-id='<?= $row['id'] ?>' 
                                                data-price='<?= $row['price'] ?>'>
                                            <div class="flex justify-between items-start">
                                                <div class="flex-1">
                                                    <p class="font-semibold text-gray-800 mb-1"><?= $row['name'] ?></p>
                                                    <p class="text-sm text-gray-500"><?= $row['code'] ?></p>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-lg font-bold text-billiard-green">L. <?= number_format($row['price'], 2) ?></p>
                                                </div>
                                            </div>
                                        </button>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Section -->
                <div class="order-section bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-4">
                     <!-- Customer Field (Moved) -->
                    <div class="mb-4 bg-white p-3 rounded-lg shadow-sm">
                        <label for="cliente" class="text-xs font-bold text-gray-700 block mb-1 uppercase tracking-wide">
                            <i class="fas fa-user mr-1 text-billiard-green"></i> Cliente
                        </label>
                        <input type="text" name="cliente" id="cliente" 
                               class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-billiard-green focus:border-billiard-green outline-none"
                               value="<?php echo isset($cliente) ? $cliente : 'CONSUMIDOR FINAL'; ?>" 
                               placeholder="Nombre del cliente"
                               required />
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-shopping-cart mr-2 text-billiard-green"></i>
                        Orden Actual
                    </h3>
                    
                    <!-- Order Items -->
                    <div class="order-items-holder bg-white rounded-lg mb-4 p-2">
                        <div class="order-items-header">
                            <div class="grid grid-cols-12 gap-2 bg-gradient-to-r from-billiard-green to-billiard-dark text-white rounded-lg p-3 text-sm font-semibold">
                                <div class="col-span-3 text-center">Cant.</div>
                                <div class="col-span-6 text-center">Producto</div>
                                <div class="col-span-3 text-center">Total</div>
                            </div>
                        </div>
                        <div id="order-items-body" class="mt-2"></div>
                    </div>

                    <!-- Totals -->
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-700">Total:</span>
                            <div class="total-display" id="grand_total">L. 0.00</div>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-700">Pagado:</span>
                            <input type="number" 
                                   step="any" 
                                   name="tendered_amount" 
                                   class="w-32 px-3 py-2 border-2 border-gray-200 rounded-lg text-right font-semibold focus:ring-2 focus:ring-billiard-green focus:border-transparent outline-none"
                                   required 
                                   value="0">
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-700">Cambio:</span>
                            <div class="total-display" id="change">L. 0.00</div>
                        </div>
                        
                        <button type="submit" class="checkout-btn w-full">
                            <i class="fas fa-check-circle mr-2"></i>
                            Procesar Orden
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Item Clone Template -->
<template id="item-clone">
    <div class="order-item p-3 grid grid-cols-12 gap-2 items-center">
        <input type="hidden" name="menu_id[]" value="">
        <input type="hidden" name="price[]" value="">
        
        <!-- Quantity Controls -->
        <div class="col-span-3">
            <div class="flex items-center justify-center space-x-1">
                <button class="minus-qty bg-red-500 hover:bg-red-600 text-white w-8 h-8 rounded-lg flex items-center justify-center transition-colors duration-200" type="button">
                    <i class="fas fa-minus text-xs"></i>
                </button>
                <input type="number" 
                       min='1' 
                       value='1' 
                       name="quantity[]" 
                       class="w-12 text-center font-semibold border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-billiard-green focus:border-transparent outline-none"
                       required>
                <button class="plus-qty bg-green-500 hover:bg-green-600 text-white w-8 h-8 rounded-lg flex items-center justify-center transition-colors duration-200" type="button">
                    <i class="fas fa-plus text-xs"></i>
                </button>
            </div>
        </div>
        
        <!-- Product Info -->
        <div class="col-span-6">
            <div class="flex items-start space-x-2">
                <button class="rem-item text-red-500 hover:text-red-700 transition-colors duration-200">
                    <i class="fas fa-times-circle"></i>
                </button>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 menu_name">Menu name</p>
                                                    <p class="text-sm text-gray-500 menu_price">x L. 0.00</p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Item Total -->
                                        <div class="col-span-3 text-right">
                                            <p class="font-bold text-billiard-green menu_total">L. 0.00</p>
                                        </div>
                                    </div>
                                </template>

<script>
    $(document).ready(function() {
        // Generar un número aleatorio entre 100000 y 999999
        var randomValue = Math.floor(Math.random() * 900000) + 100000;
        
        // Asignar el valor aleatorio al campo hidden
        $('#order_id').val(randomValue);
    });
    
    function calc_total() {
        var gt = 0;
        $('#order-items-body .order-item').each(function() {
            var total = 0;
            var price = $(this).find('input[name="price[]"]').val()
            price = price > 0 ? price : 0;
            var qty = $(this).find('input[name="quantity[]"]').val()
            qty = qty > 0 ? qty : 0;
            total = parseFloat(price) * parseFloat(qty)
            gt += parseFloat(total)
            $(this).find('.menu_total').text("L. " + parseFloat(total).toLocaleString('en-US', {
                style: 'decimal',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }))
        })
        $('[name="total_amount"]').val(gt).trigger('change')
        $('#grand_total').text("L. " + parseFloat(gt).toLocaleString('en-US', {
            style: 'decimal',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }))

    }
    
    $(function() {
        $('body').addClass('sidebar-collapse')
        if ($('.menu-items .grid > div:visible').length > 0) {
            if ($('.menu-items').hasClass('empty-data') == true) {
                $('.menu-items').removeClass('empty-data');
            }
        } else {
            if ($('.menu-items').hasClass('empty-data') == false) {
                $('.menu-items').addClass('empty-data');
            }
        }
        
        $('.category-btn').click(function() {
            $('.category-btn.active').removeClass('active').addClass('bg-white border-2 border-gray-200 text-gray-700');
            $(this).removeClass('bg-white border-2 border-gray-200 text-gray-700').addClass('active');
            var id = $(this).attr('data-id');
            $('.menu-item').addClass('hidden');
            if(id == 'all'){
                $('.menu-item').removeClass('hidden');
            } else {
                $('.menu-item[data-cat-id="' + id + '"]').removeClass('hidden');
            }
            
            if ($('.menu-items .grid > div:visible').length > 0) {
                if ($('.menu-items').hasClass('empty-data') == true) {
                    $('.menu-items').removeClass('empty-data');
                }
            } else {
                if ($('.menu-items').hasClass('empty-data') == false) {
                    $('.menu-items').addClass('empty-data');
                }
            }
        })

        $('.menu-item-btn').click(function() {
            var id = $(this).attr('data-id')
            var price = $(this).attr('data-price')
            var name = $(this).find('.font-semibold').text().trim()
            var item = $('#item-clone').html()
            
            if ($('#order-items-body .order-item[data-id="' + id + '"]').length > 0) {
                item = $('#order-items-body .order-item[data-id="' + id + '"]')
                var qty = item.find('input[name="quantity[]"]').val()
                qty = qty > 0 ? qty : 0;
                qty = parseInt(qty) + 1;
                item.find('input[name="quantity[]"]').val(qty)
                calc_total()
                return false;
            }
            
            item = $(item).attr('data-id', id)
            item.find('input[name="menu_id[]"]').val(id)
            item.find('input[name="price[]"]').val(price)
            item.find('.menu_name').text(name)
            item.find('.menu_price').text("x L. " + (parseFloat(price).toLocaleString('en-US', {
                style: 'decimal',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })))
            item.find('.menu_total').text("L. " + (parseFloat(price).toLocaleString('en-US', {
                style: 'decimal',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })))
            $('#order-items-body').append(item)
            calc_total()
            
            item.find('.minus-qty').click(function() {
                var qty = item.find('input[name="quantity[]"]').val()
                qty = qty > 0 ? qty : 0;
                qty = qty == 1 ? 1 : parseInt(qty) - 1
                item.find('input[name="quantity[]"]').val(qty)
                calc_total()
            })
            
            item.find('.plus-qty').click(function() {
                var qty = item.find('input[name="quantity[]"]').val()
                qty = qty > 0 ? qty : 0;
                qty = parseInt(qty) + 1
                item.find('input[name="quantity[]"]').val(qty)
                calc_total()
            })
            
            item.find('.rem-item').click(function() {
                if (confirm("¿Deseas eliminar este producto?") == true) {
                    item.remove()
                    calc_total()
                }
            })
        })
        
        $('input[name="tendered_amount"], input[name="total_amount"]').on('input change', function() {
            var total = $('input[name="total_amount"]').val()
            var tendered = $('input[name="tendered_amount"]').val()
            total = total > 0 ? total : 0;
            tendered = tendered > 0 ? tendered : 0;
            var change = parseFloat(tendered) - parseFloat(total)
            $('#change').text("L. " + parseFloat(change).toLocaleString('en-US', {
                style: 'decimal',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }))
        })
        
        $('#sales-form').submit(function(e) {
            e.preventDefault()
            if ($('#order-items-body .order-item').length <= 0) {
                alert_toast("Agrega al menos 1 producto", "indigo")
                return false;
            }
            
            start_loader()
            $.ajax({
                url: _base_url_ + "classes/Master.php?f=place_order",
                method: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                error: err => {
                    console.log(err)
                    alert_toast("Ocurrió un error", "error")
                    end_loader()
                },
                success: function(resp) {
                    if (resp.status == 'success') {
                        alert_toast(resp.msg, 'success')
                        setTimeout(() => {
                            setTimeout(() => {
                                location.reload()
                            }, 300);
                        }, 200);
                    } else if (!!resp.msg) {
                        alert_toast(resp.msg, 'error')
                    } else {
                        alert_toast(resp.msg, 'error')
                    }
                    end_loader()
                }
            })
        })
    })
</script>