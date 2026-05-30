<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pedidos".
 *
 * @property int $id_pedido
 * @property string $fecha_pedido
 * @property float $total
 * @property int $clientes_id_cliente
 *
 * @property Clientes $clientesIdCliente
 * @property DetallePedido[] $detallePedidos
 */
class Pedidos extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pedidos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_pedido', 'total', 'clientes_id_cliente'], 'required'],
            [['fecha_pedido'], 'safe'],
            [['total'], 'number'],
            [['total'], 'compare', 'compareValue' => 0, 'operator' => '>=', 'message' => 'El total no puede ser un valor negativo.'],
            [['clientes_id_cliente'], 'integer'],
            [['clientes_id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Clientes::class, 'targetAttribute' => ['clientes_id_cliente' => 'id_cliente']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_pedido' => 'Id Pedido',
            'fecha_pedido' => 'Fecha Pedido',
            'total' => 'Total',
            'clientes_id_cliente' => 'Clientes Id Cliente',
        ];
    }

    /**
     * Gets query for [[ClientesIdCliente]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClientesIdCliente()
    {
        return $this->hasOne(Clientes::class, ['id_cliente' => 'clientes_id_cliente']);
    }

    /**
     * Gets query for [[DetallePedidos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDetallePedidos()
    {
        return $this->hasMany(DetallePedido::class, ['pedidos_id_pedido' => 'id_pedido']);
    }

}
