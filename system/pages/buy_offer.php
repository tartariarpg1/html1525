<?php
/**
 * Market System - Buy Offer
 *
 * @package   MyAAC
 * @author    Thaloria Global
 * @copyright 2024
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Comprar Oferta';

if (!$logged) {
    $content = '<div class="alert alert-danger">Debes estar logueado para comprar ofertas.</div>';
    return;
}

if (!isset($_GET['id']) && !isset($_POST['offer_id'])) {
    $content = '<div class="alert alert-danger">Oferta inválida.</div>';
    return;
}

$offerId = isset($_GET['id']) ? (int)$_GET['id'] : (int)$_POST['offer_id'];
$account_id = $account_logged->getId();

// Obtener la oferta
$offerQuery = $db->query("SELECT * FROM auction_system WHERE id = {$offerId} LIMIT 1");
if (!$offerQuery || $offerQuery->rowCount() == 0) {
    $content = '<div class="alert alert-danger">Oferta no encontrada.</div>';
    return;
}

$offer = $offerQuery->fetch();

// Verificar que la oferta tiene items disponibles
$remainingCount = isset($offer['remaining_count']) ? (int)$offer['remaining_count'] : (int)$offer['count'];
if ($remainingCount <= 0) {
    $content = '<div class="alert alert-danger">Esta oferta ya no tiene items disponibles.</div>';
    return;
}

// Calcular precio por unidad
$pricePerUnit = isset($offer['price_per_unit']) && $offer['price_per_unit'] > 0 
    ? (int)$offer['price_per_unit'] 
    : (int)($offer['value'] / max(1, $offer['count']));

// Obtener lista de items
$items = [];
if (function_exists('getItemList')) {
    $items = getItemList();
}

$itemName = isset($items[$offer['item_id']]) ? $items[$offer['item_id']] : $offer['item_name'];

// Si no se ha seleccionado cantidad ni personaje
if (!isset($_POST['quantity']) && !isset($_POST['player_id'])) {
    // Mostrar selección de cantidad
    $content = '
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Seleccionar Cantidad</h1>
                <hr>
                <div class="alert alert-info">
                    <p><strong>Item:</strong> ' . htmlspecialchars($itemName) . '</p>
                    <p><strong>Disponibles:</strong> ' . $remainingCount . ' / ' . $offer['count'] . '</p>
                    <p><strong>Precio por unidad:</strong> ' . number_format($pricePerUnit) . ' gp</p>
                </div>
                
                <form action="?subtopic=buy_offer" method="POST">
                    <input type="hidden" name="offer_id" value="' . $offerId . '">
                    <div class="form-group">
                        <label for="quantity">Cantidad a comprar:</label>
                        <input type="number" id="quantity" name="quantity" class="form-control" 
                               min="1" max="' . $remainingCount . '" value="1" required style="max-width: 200px;">
                        <small class="form-text text-muted">Máximo: ' . $remainingCount . ' unidades</small>
                    </div>
                    <button type="submit" class="btn btn-primary">Continuar</button>
                    <a href="?subtopic=market" class="btn btn-default">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
    ';
    return;
}

// Si se seleccionó cantidad pero no personaje
if (isset($_POST['quantity']) && !isset($_POST['player_id'])) {
    $quantity = (int)$_POST['quantity'];
    
    if ($quantity <= 0 || $quantity > $remainingCount) {
        $content = '<div class="alert alert-danger">Cantidad inválida. Máximo disponible: ' . $remainingCount . '</div>';
        return;
    }
    
    $totalPrice = $quantity * $pricePerUnit;
    
    // Obtener personajes de la cuenta
    $charsQuery = $db->query("
        SELECT id, name, level
        FROM players
        WHERE account_id = {$account_id}
        ORDER BY level DESC
    ");
    
    if (!$charsQuery || $charsQuery->rowCount() == 0) {
        $content = '<div class="alert alert-danger">No se encontraron personajes en tu cuenta.</div>';
        return;
    }
    
    $content = '
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Seleccionar Personaje</h1>
                <hr>
                <div class="alert alert-info">
                    <p><strong>Item:</strong> ' . htmlspecialchars($itemName) . '</p>
                    <p><strong>Cantidad:</strong> ' . $quantity . '</p>
                    <p><strong>Precio total:</strong> ' . number_format($totalPrice) . ' gp</p>
                </div>
                <p>Selecciona el personaje que recibirá el ítem:</p>
                
                <table class="table table-striped table-hover" style="max-width: 400px; margin: 0 auto;">
                    <thead>
                        <tr class="yellow">
                            <th>Personaje</th>
                            <th>Nivel</th>
                            <th>Seleccionar</th>
                        </tr>
                    </thead>
                    <tbody>
    ';
    
    while ($c = $charsQuery->fetch()) {
        $content .= '
        <tr>
            <td>' . htmlspecialchars($c['name']) . '</td>
            <td>' . $c['level'] . '</td>
            <td>
                <form action="?subtopic=buy_offer" method="POST">
                    <input type="hidden" name="offer_id" value="' . $offerId . '">
                    <input type="hidden" name="quantity" value="' . $quantity . '">
                    <input type="hidden" name="player_id" value="' . $c['id'] . '">
                    <button type="submit" class="btn btn-primary btn-sm">Seleccionar</button>
                </form>
            </td>
        </tr>
        ';
    }
    
    $content .= '
                    </tbody>
                </table>
                <p style="margin-top: 20px;"><a href="?subtopic=market" class="btn btn-default">Cancelar</a></p>
            </div>
        </div>
    </div>
    ';
    
    return;
}

// Si no se ha seleccionado personaje
if (!isset($_POST['player_id'])) {
    // Obtener personajes de la cuenta
    $charsQuery = $db->query("
        SELECT id, name, level
        FROM players
        WHERE account_id = {$account_id}
        ORDER BY level DESC
    ");
    
    if (!$charsQuery || $charsQuery->rowCount() == 0) {
        $content = '<div class="alert alert-danger">No se encontraron personajes en tu cuenta.</div>';
        return;
    }
    
    $content = '
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Seleccionar Personaje</h1>
                <hr>
                <p>Selecciona el personaje que recibirá el ítem:</p>
                
                <table class="table table-striped table-hover" style="max-width: 400px; margin: 0 auto;">
                    <thead>
                        <tr class="yellow">
                            <th>Personaje</th>
                            <th>Nivel</th>
                            <th>Seleccionar</th>
                        </tr>
                    </thead>
                    <tbody>
    ';
    
    while ($c = $charsQuery->fetch()) {
        $content .= '
        <tr>
            <td>' . htmlspecialchars($c['name']) . '</td>
            <td>' . $c['level'] . '</td>
            <td>
                <form action="?subtopic=buy_offer" method="POST">
                    <input type="hidden" name="offer_id" value="' . $offerId . '">
                    <input type="hidden" name="player_id" value="' . $c['id'] . '">
                    <button type="submit" class="btn btn-primary btn-sm">Seleccionar</button>
                </form>
            </td>
        </tr>
        ';
    }
    
    $content .= '
                    </tbody>
                </table>
                <p style="margin-top: 20px;"><a href="?subtopic=market" class="btn btn-default">Cancelar</a></p>
            </div>
        </div>
    </div>
    ';
    
    return;
}

// Procesar compra
$player_db_id = (int)$_POST['player_id'];

// Verificar que el personaje pertenece a la cuenta
$buyerQuery = $db->query("
    SELECT *
    FROM players
    WHERE id = {$player_db_id} AND account_id = {$account_id}
    LIMIT 1
");

if (!$buyerQuery || $buyerQuery->rowCount() == 0) {
    $content = '<div class="alert alert-danger">Error: el personaje seleccionado no pertenece a tu cuenta.</div>';
    return;
}

$buyer = $buyerQuery->fetch();

if (!isset($buyer['balance'])) {
    $content = '<div class="alert alert-danger">Error: la tabla players no tiene el campo balance.</div>';
    return;
}

$balance = (int)$buyer['balance'];
$itemId = (int)$offer['item_id'];
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : (int)$offer['count'];
$remainingCount = isset($offer['remaining_count']) ? (int)$offer['remaining_count'] : (int)$offer['count'];
$pricePerUnit = isset($offer['price_per_unit']) && $offer['price_per_unit'] > 0 
    ? (int)$offer['price_per_unit'] 
    : (int)($offer['value'] / max(1, $offer['count']));
$totalPrice = $quantity * $pricePerUnit;
$sellerId = (int)$offer['player_id'];

// Validaciones
if ($quantity <= 0 || $quantity > $remainingCount) {
    $content = '
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-danger">Cantidad inválida. Máximo disponible: ' . $remainingCount . '</div>
                <p><a href="?subtopic=market" class="btn btn-primary">Volver al Marketplace</a></p>
            </div>
        </div>
    </div>
    ';
    return;
}

if ($balance < $totalPrice) {
    $content = '
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>No tienes suficiente oro</h2>
                <p>Necesitas <strong>' . number_format($totalPrice) . ' gp</strong> para comprar ' . $quantity . ' unidades.</p>
                <p>Tienes: <strong>' . number_format($balance) . ' gp</strong></p>
                <p><a href="?subtopic=market" class="btn btn-primary">Volver al Marketplace</a></p>
            </div>
        </div>
    </div>
    ';
    return;
}

if ($sellerId === $player_db_id) {
    $content = '
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-warning">No puedes comprar tu propia oferta.</div>
                <p><a href="?subtopic=market" class="btn btn-primary">Volver al Marketplace</a></p>
            </div>
        </div>
    </div>
    ';
    return;
}

// Iniciar transacción
$db->beginTransaction();

try {
    // Descontar del comprador
    $newBalance = $balance - $totalPrice;
    $db->exec("
        UPDATE players
        SET balance = {$newBalance}
        WHERE id = {$player_db_id}
        LIMIT 1
    ");
    
    // Pagar al vendedor
    $sellerQuery = $db->query("SELECT balance FROM players WHERE id = {$sellerId} LIMIT 1");
    if ($sellerQuery && $sellerQuery->rowCount() > 0) {
        $seller = $sellerQuery->fetch();
        $sellerNewBalance = (int)$seller['balance'] + $totalPrice;
        $db->exec("
            UPDATE players
            SET balance = {$sellerNewBalance}
            WHERE id = {$sellerId}
            LIMIT 1
        ");
    }
    
    // Crear orden de entrega
    $db->exec("
        INSERT INTO market_orders (player_id, item_id, count)
        VALUES ({$player_db_id}, {$itemId}, {$quantity})
    ");
    
    // Actualizar remaining_count
    $newRemainingCount = $remainingCount - $quantity;
    if ($newRemainingCount <= 0) {
        // Si no quedan items, eliminar la oferta
        $db->exec("DELETE FROM auction_system WHERE id = {$offerId} LIMIT 1");
    } else {
        // Actualizar remaining_count
        $db->exec("
            UPDATE auction_system 
            SET remaining_count = {$newRemainingCount}
            WHERE id = {$offerId} 
            LIMIT 1
        ");
    }
    
    // Confirmar transacción
    $db->commit();
    
    $itemName = isset($items[$itemId]) ? $items[$itemId] : $offer['item_name'];
    
    $content = '
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Compra Realizada</h1>
                <hr>
                
                <div class="alert alert-success">
                    <p><strong>Compraste:</strong> ' . htmlspecialchars($itemName) . '</p>
                    <p>
                        Cantidad: ' . $quantity . '<br>
                        Precio por unidad: ' . number_format($pricePerUnit) . ' gp<br>
                        Precio total: ' . number_format($totalPrice) . ' gp<br>
                        Nuevo balance: ' . number_format($newBalance) . ' gp
                    </p>
                </div>
                
                <p>El ítem será entregado en tu <strong>backpack</strong> cuando estés online en una <strong>zona PZ</strong>.</p>
                
                <p><a href="?subtopic=market" class="btn btn-primary">Volver al Marketplace</a></p>
            </div>
        </div>
    </div>
    ';
    
} catch (Exception $e) {
    // Revertir transacción
    $db->rollBack();
    
    $content = '
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-danger">
                    <p>Error al procesar la compra: ' . htmlspecialchars($e->getMessage()) . '</p>
                    <p>El cobro ha sido revertido.</p>
                </div>
                <p><a href="?subtopic=market" class="btn btn-primary">Volver al Marketplace</a></p>
            </div>
        </div>
    </div>
    ';
}

