<?php
/**
 * Market System - Marketplace
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Marketplace';

// Configuración
$imageBaseUrl = 'https://www.thaloria-global.com/images/items';
$imageType = 'gif'; // o 'png' dependiendo del formato que uses
$perPage = 20;

// Obtener lista de items
$items = [];
if (function_exists('getItemList')) {
    $items = getItemList();
}

// Búsqueda
$compare = isset($_GET['compare']) ? trim($_GET['compare']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// Construir WHERE clause
$where = '1';
if (!empty($compare)) {
    if (ctype_digit($compare)) {
        $compareVal = (int)$compare;
        $where = "`a`.`item_id` = {$compareVal}";
    } else {
        $queryIds = array();
        if (is_array($items)) {
            foreach ($items as $id => $name) {
                if (stripos($name, $compare) !== false) {
                    $queryIds[] = $id;
                }
            }
        }
        $where = (!empty($queryIds)) ? "`a`.`item_id` IN (" . implode(',', $queryIds) . ")" : "0";
    }
}

// Inicializar variables
$content = '';
$totalRows = 0;
$totalPages = 1;
$offers = [];

// Verificar que $db esté definido
if (!isset($db)) {
    $content = '<div class="alert alert-danger">Error: Conexión a la base de datos no disponible.</div>';
    return;
}

// Contar total de ofertas (solo las que tienen remaining_count > 0)
try {
    // Verificar si la tabla existe antes de hacer la consulta
    $tableCheck = $db->query("SHOW TABLES LIKE 'auction_system'");
    if (!$tableCheck || !$tableCheck->fetch()) {
        // La tabla no existe, continuar sin ofertas (mostrará mensaje de "No hay ofertas")
        $totalRows = 0;
    } else {
        $totalQuery = $db->query("
            SELECT COUNT(*) AS total 
            FROM `auction_system` AS `a` 
            INNER JOIN `players` AS `p` ON `a`.`player_id` = `p`.`id` 
            WHERE {$where} AND (a.remaining_count > 0 OR a.remaining_count IS NULL)
        ");
        
        if ($totalQuery) {
            $total = $totalQuery->fetch();
            $totalRows = $total ? (int)$total['total'] : 0;
            $totalPages = max(1, ceil($totalRows / $perPage));
        }
        
        // Obtener ofertas (solo las que tienen remaining_count > 0)
        if ($totalRows > 0) {
            $offersQuery = $db->query("
                SELECT 
                    a.id,
                    a.player_id,
                    a.item_name,
                    a.item_id,
                    a.count AS amount,
                    a.remaining_count,
                    a.value AS price,
                    a.price_per_unit,
                    a.date AS created,
                    p.name AS player_name
                FROM `auction_system` AS a
                INNER JOIN `players` AS p ON a.player_id = p.id
                WHERE {$where} AND (a.remaining_count > 0 OR a.remaining_count IS NULL)
                ORDER BY a.date DESC
                LIMIT {$offset}, {$perPage}
            ");
            
            if ($offersQuery) {
                while ($offer = $offersQuery->fetch()) {
                    $offers[] = $offer;
                }
            }
        }
    }
} catch (Exception $e) {
    error_log("Error en market.php: " . $e->getMessage());
    $content = '<div class="alert alert-danger">Error al cargar las ofertas del marketplace. Por favor, contacta con el administrador.</div>';
    return;
}

// Debug: Verificar si hay ofertas sin JOIN (para debug temporal)
if (empty($offers) && empty($compare) && isset($db)) {
    try {
        $debugQuery = $db->query("SELECT COUNT(*) AS total FROM `auction_system`");
        $debugTotal = $debugQuery ? $debugQuery->fetch() : null;
        $debugCount = $debugTotal ? (int)$debugTotal['total'] : 0;
        
        if ($debugCount > 0) {
            // Intentar consulta sin JOIN para ver qué pasa
            $testQuery = $db->query("SELECT * FROM `auction_system` LIMIT 1");
            if ($testQuery) {
                $testOffer = $testQuery->fetch();
                if ($testOffer && isset($testOffer['player_id'])) {
                    // Verificar si el player_id existe
                    $playerCheck = $db->query("SELECT id FROM `players` WHERE id = " . (int)$testOffer['player_id'] . " LIMIT 1");
                    $playerExists = $playerCheck ? $playerCheck->fetch() : null;
                    
                    if (!$playerExists) {
                        $content .= '<div class="alert alert-danger">Error: El player_id ' . (int)$testOffer['player_id'] . ' de la oferta no existe en la tabla players. Esto puede causar que las ofertas no se muestren.</div>';
                    }
                }
            }
        }
    } catch (Exception $e) {
        // Silenciar errores de debug
        error_log("Debug error en market.php: " . $e->getMessage());
    }
}

$content = '
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Marketplace - Thaloria Global</h1>
            <hr>
            
            <div class="alert alert-info" style="margin-bottom: 20px;">
                <h3 style="margin-top: 0;">¿Cómo funciona el Marketplace?</h3>
                <p><strong>El Marketplace de Thaloria Global</strong> te permite comprar y vender items de forma segura entre jugadores.</p>
                
                <h4>📤 Para Vender Items:</h4>
                <ol>
                    <li>Entra al juego con tu personaje</li>
                    <li>Asegúrate de tener los items que quieres vender en tu inventario</li>
                    <li>Usa el comando: <code>!offer nombreItem, cantidad, precio</code></li>
                    <li><strong>Ejemplo:</strong> <code>!offer mace, 1, 30</code> (vende 1 mace por 30 gold coins)</li>
                    <li><strong>Ejemplo:</strong> <code>!offer crystal coin, 100, 50000</code> (vende 100 crystal coins por 50,000 gold coins)</li>
                </ol>
                
                <div class="alert alert-info" style="margin-top: 15px; margin-bottom: 15px;">
                    <strong>💡 Gestionar ofertas con !offers:</strong>
                    <p>Usa el comando <code>!offers</code> en el juego para acceder a todas las funciones del marketplace.</p>
                    <p><strong>Al ejecutar <code>!offers</code> verás:</strong></p>
                    <ul style="margin-bottom: 0;">
                        <li>Información sobre cómo crear ofertas con <code>!offer</code></li>
                        <li>Dos botones: <strong>"Remove"</strong> y <strong>"Buy"</strong></li>
                    </ul>
                </div>
                
                <div class="alert alert-warning" style="margin-top: 15px; margin-bottom: 15px;">
                    <strong>🗑️ Botón "Remove" - Eliminar tus ofertas:</strong>
                    <ul style="margin-bottom: 0;">
                        <li>Muestra solo <strong>tus ofertas activas</strong></li>
                        <li>Selecciona una oferta de la lista</li>
                        <li>Haz clic en el botón <strong>"Remove"</strong></li>
                        <li>Los items se devolverán automáticamente a tu mochila</li>
                        <li>La oferta será eliminada del marketplace</li>
                        <li><strong>Importante:</strong> Necesitas tener espacio en tu mochila y capacidad suficiente</li>
                    </ul>
                </div>
                
                <div class="alert alert-success" style="margin-top: 15px; margin-bottom: 15px;">
                    <strong>🛒 Botón "Buy" - Comprar ofertas disponibles:</strong>
                    <ul style="margin-bottom: 0;">
                        <li>Muestra todas las ofertas disponibles de otros jugadores</li>
                        <li>Selecciona la oferta que deseas comprar</li>
                        <li>Haz clic en el botón <strong>"Buy"</strong></li>
                        <li>El dinero se descontará automáticamente de tu balance del banco</li>
                        <li>El vendedor recibirá el pago instantáneamente</li>
                        <li>El item será entregado en tu mochila cuando estés online en una zona PZ</li>
                        <li><strong>Requisitos:</strong> Debes tener suficiente dinero en el banco</li>
                    </ul>
                </div>
                
                <div class="alert alert-warning" style="margin-top: 15px; margin-bottom: 15px;">
                    <strong>⚠️ Importante al vender:</strong>
                    <ul style="margin-bottom: 0;">
                        <li>Los items se quitarán de tu inventario inmediatamente</li>
                        <li>Puedes usar el <strong>nombre del item</strong> o su <strong>ID numérico</strong></li>
                        <li>El precio debe ser en <strong>gold coins</strong></li>
                        <li>Recibirás el dinero automáticamente cuando alguien compre tu oferta</li>
                    </ul>
                </div>
                
                <h4>📥 Para Comprar Items:</h4>
                <p><strong>Opción 1: Desde el Juego (Recomendado)</strong></p>
                <ol>
                    <li>Entra al juego con tu personaje</li>
                    <li>Usa el comando <code>!offers</code></li>
                    <li>Haz clic en el botón <strong>"Buy"</strong></li>
                    <li>Selecciona la oferta que deseas comprar de la lista</li>
                    <li>Haz clic en el botón <strong>"Buy"</strong> nuevamente</li>
                    <li>El dinero se descontará automáticamente de tu balance del banco</li>
                    <li>El item será entregado en tu <strong>mochila</strong> cuando estés online en una <strong>zona PZ</strong></li>
                </ol>
                
                <p><strong>Opción 2: Desde la Página Web</strong></p>
                <ol>
                    <li>Busca el item que quieres comprar en esta página</li>
                    <li>Haz clic en el botón <strong>"Comprar"</strong></li>
                    <li>Selecciona qué personaje recibirá el item</li>
                    <li>El dinero se descontará automáticamente de tu balance del banco</li>
                    <li>El item será entregado en tu <strong>mochila</strong> cuando estés online en una <strong>zona PZ</strong></li>
                </ol>
                
                <div class="alert alert-success" style="margin-top: 15px; margin-bottom: 15px;">
                    <strong>✅ Ventajas del Sistema:</strong>
                    <ul style="margin-bottom: 0;">
                        <li>Transacciones seguras y automáticas</li>
                        <li>Pago instantáneo al vendedor</li>
                        <li>Entrega automática en zona PZ</li>
                        <li>Búsqueda fácil de items por nombre o ID</li>
                        <li>Sin intermediarios, compra directa entre jugadores</li>
                    </ul>
                </div>
                
                <h4>💡 Comandos del Marketplace:</h4>
                <ul>
                    <li><strong><code>!offer nombreItem, cantidad, precio</code></strong> - Crear una oferta de venta
                        <ul>
                            <li>Ejemplo: <code>!offer mace, 1, 30</code> (vende 1 mace por 30 gold coins)</li>
                            <li>Ejemplo: <code>!offer crystal coin, 100, 50000</code> (vende 100 crystal coins por 50,000 gold coins)</li>
                            <li>Los items se quitarán de tu inventario inmediatamente</li>
                            <li>Recibirás el dinero cuando alguien compre tu oferta</li>
                        </ul>
                    </li>
                    <li><strong><code>!offers</code></strong> - Panel de gestión del marketplace
                        <ul>
                            <li>Muestra información sobre cómo crear ofertas</li>
                            <li><strong>Botón "Remove":</strong> Ver y eliminar tus ofertas activas</li>
                            <li><strong>Botón "Buy":</strong> Ver y comprar ofertas de otros jugadores</li>
                            <li>Todo desde el juego, sin necesidad de usar la página web</li>
                        </ul>
                    </li>
                </ul>
                
                <h4>💡 Consejos y Notas Importantes:</h4>
                <ul>
                    <li><strong>Para Vendedores:</strong>
                        <ul>
                            <li>Revisa los precios antes de vender para no poner precios muy altos o bajos</li>
                            <li>Usa <code>!offers</code> → <strong>"Remove"</strong> para eliminar ofertas que ya no quieras vender</li>
                            <li>Los items se devuelven a tu mochila cuando eliminas una oferta</li>
                            <li>Recibirás el dinero automáticamente cuando alguien compre tu oferta</li>
                        </ul>
                    </li>
                    <li><strong>Para Compradores:</strong>
                        <ul>
                            <li>Puedes comprar desde el juego usando <code>!offers</code> → <strong>"Buy"</strong></li>
                            <li>O puedes comprar desde esta página web haciendo clic en el botón "Comprar"</li>
                            <li>Asegúrate de tener suficiente dinero en el banco antes de comprar</li>
                            <li>El sistema entrega items cada 30 segundos cuando estás en zona PZ</li>
                            <li>Asegúrate de tener espacio en tu mochila antes de comprar</li>
                        </ul>
                    </li>
                    <li><strong>General:</strong>
                        <ul>
                            <li>Usa la función de búsqueda para comparar precios de diferentes vendedores</li>
                            <li>Usa <code>!offers</code> regularmente para gestionar tus ofertas activas</li>
                            <li>Todas las transacciones son seguras y automáticas</li>
                        </ul>
                    </li>
                </ul>
            </div>
            
            <hr>
            
            <p>Estas son las ofertas actuales de venta creadas con el comando <strong>!offer</strong> en el juego.</p>
            
            <form action="" method="GET" class="market_item_search" style="margin-bottom: 20px;">
                <div class="form-group">
                    <label for="compareSearch">Buscar item:</label>
                    <input type="text" id="compareSearch" name="compare" class="form-control" value="' . htmlspecialchars($compare) . '" placeholder="Nombre o ID del item">
                    <input type="hidden" name="subtopic" value="market">
                    <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Buscar</button>
                </div>
            </form>
';

if (!empty($compare)) {
    $content .= '<h2>Resultados de búsqueda para "' . htmlspecialchars($compare) . '"</h2>';
}

if (!empty($offers)) {
    $content .= '
    <table class="table table-striped table-hover">
        <thead>
            <tr class="yellow">
                <th>ID Oferta</th>
                <th>Nombre del Item</th>
                <th>Item</th>
                <th>Disponible</th>
                <th>Precio por Unidad</th>
                <th>Fecha</th>
                <th>Vendedor</th>
                <th>Comparar</th>
                <th>Comprar</th>
            </tr>
        </thead>
        <tbody>
    ';
    
    foreach ($offers as $o) {
        $itemName = isset($items[$o['item_id']]) ? $items[$o['item_id']] : $o['item_name'];
        $itemImage = $imageBaseUrl . "/" . $o['item_id'] . "." . $imageType;
        
        // Calcular precio por unidad
        $remainingCount = isset($o['remaining_count']) ? (int)$o['remaining_count'] : (int)$o['amount'];
        $pricePerUnit = isset($o['price_per_unit']) && $o['price_per_unit'] > 0 
            ? (int)$o['price_per_unit'] 
            : (int)($o['price'] / max(1, $o['amount']));
        
        $pricePerUnitFormatted = number_format($pricePerUnit, 0, "", " ");
        $createdDate = date('d/m/Y H:i', $o['created']);
        
        $content .= '
        <tr>
            <td>' . $o['id'] . '</td>
            <td>' . htmlspecialchars($itemName) . '</td>
            <td><img src="' . $itemImage . '" alt="Item Image" style="width: 32px; height: 32px;"></td>
            <td>' . $remainingCount . '/' . $o['amount'] . '</td>
            <td>' . $pricePerUnitFormatted . ' gp c/u</td>
            <td>' . $createdDate . '</td>
            <td>
                <a target="_BLANK" href="?subtopic=characters&name=' . urlencode($o['player_name']) . '">
                    ' . htmlspecialchars($o['player_name']) . '
                </a>
            </td>
            <td>
                <a href="?subtopic=market&compare=' . $o['item_id'] . '" class="btn btn-sm btn-info">Comparar</a>
            </td>
            <td>
                <a href="?subtopic=buy_offer&id=' . $o['id'] . '" class="btn btn-sm btn-success needconfirmation" 
                   data-item-name="' . htmlspecialchars($itemName) . '" 
                   data-item-cost="' . $pricePerUnitFormatted . ' gp c/u">
                    Comprar
                </a>
            </td>
        </tr>
        ';
    }
    
    $content .= '
        </tbody>
    </table>
    ';
    
    // Paginación
    if ($totalPages > 1) {
        $content .= '<div style="margin-top: 20px; text-align: center;">';
        
        if ($page > 1) {
            $prevLink = '?subtopic=market&page=' . ($page - 1);
            if ($compare) {
                $prevLink .= '&compare=' . urlencode($compare);
            }
            $content .= '<a href="' . $prevLink . '" class="btn btn-default">&laquo; Anterior</a> ';
        }
        
        $content .= '<span>Página ' . $page . ' de ' . $totalPages . '</span>';
        
        if ($page < $totalPages) {
            $nextLink = '?subtopic=market&page=' . ($page + 1);
            if ($compare) {
                $nextLink .= '&compare=' . urlencode($compare);
            }
            $content .= ' <a href="' . $nextLink . '" class="btn btn-default">Siguiente &raquo;</a>';
        }
        
        $content .= '</div>';
    }
} else {
    $content .= '<p class="alert alert-info">No se encontraron ofertas.</p>';
}

$content .= '
        </div>
    </div>
</div>

<style>
.btn-buy {
    background: #4caf50;
    border: none;
    color: white;
    padding: 6px 12px;
    cursor: pointer;
    border-radius: 4px;
}
.btn-buy:hover {
    background: #45a049;
}
.market_item_search {
    margin-bottom: 20px;
}
</style>

<script src="https://code.jquery.com/jquery-latest.min.js"></script>
<script>
$(document).ready(function(){
    $(".needconfirmation").click(function(e){
        var itemname = $(this).attr("data-item-name");
        var itemcost = $(this).attr("data-item-cost");
        
        var r = confirm("¿Deseas comprar " + itemname + " por " + itemcost + "?");
        if(!r) e.preventDefault();
    });
});
</script>
';

