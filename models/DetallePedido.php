<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "detalle_pedido".
 *
 * @property int $id_detalle
 * @property int $cantidad
 * @property float $subtotal
 * @property int $pedidos_id_pedido
 * @property int $productos_id_producto
 *
 * @property Pedidos $pedidosIdPedido
 * @property Productos $productosIdProducto
 */
class DetallePedido extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'detalle_pedido';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cantidad', 'subtotal', 'pedidos_id_pedido', 'productos_id_producto'], 'required'],
            [['cantidad', 'pedidos_id_pedido', 'productos_id_producto'], 'integer'],
            [['cantidad'], 'compare', 'compareValue' => 1, 'operator' => '>=', 'message' => 'La cantidad debe ser al menos 1.'],
            [['subtotal'], 'number'],
            [['subtotal'], 'compare', 'compareValue' => 0, 'operator' => '>=', 'message' => 'El subtotal no puede ser un valor negativo.'],
            [['pedidos_id_pedido'], 'exist', 'skipOnError' => true, 'targetClass' => Pedidos::class, 'targetAttribute' => ['pedidos_id_pedido' => 'id_pedido']],
            [['productos_id_producto'], 'exist', 'skipOnError' => true, 'targetClass' => Productos::class, 'targetAttribute' => ['productos_id_producto' => 'id_producto']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_detalle' => 'Id Detalle',
            'cantidad' => 'Cantidad',
            'subtotal' => 'Subtotal',
            'pedidos_id_pedido' => 'Pedidos Id Pedido',
            'productos_id_producto' => 'Productos Id Producto',
        ];
    }

    /**
     * Gets query for [[PedidosIdPedido]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPedidosIdPedido()
    {
        return $this->hasOne(Pedidos::class, ['id_pedido' => 'pedidos_id_pedido']);
    }

    /**
     * Gets query for [[ProductosIdProducto]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductosIdProducto()
    {
        return $this->hasOne(Productos::class, ['id_producto' => 'productos_id_producto']);
    }

}
