<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "productos".
 *
 * @property int $id_producto
 * @property string $nombre_producto
 * @property string|null $categoria
 * @property float $precio
 * @property int $stock
 *
 * @property DetallePedido[] $detallePedidos
 */
class Productos extends \yii\db\ActiveRecord
{


    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'productos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['categoria'], 'default', 'value' => null],
            [['nombre_producto', 'precio', 'stock'], 'required'],
            [['precio'], 'number'],
            [['precio'], 'compare', 'compareValue' => 0, 'operator' => '>=', 'message' => 'El precio no puede ser negativo.'],
            [['stock'], 'integer'],
            [['stock'], 'compare', 'compareValue' => 0, 'operator' => '>=', 'message' => 'El stock no puede ser negativo.'],
            [['nombre_producto'], 'string', 'max' => 80],
            [['categoria'], 'string', 'max' => 40],
            [['imagen'], 'string', 'max' => 255],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, gif', 'maxSize' => 1024 * 1024 * 2, 'checkExtensionByMimeType' => true],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_producto' => 'ID Producto',
            'nombre_producto' => 'Nombre Producto',
            'categoria' => 'Categoría',
            'precio' => 'Precio',
            'stock' => 'Stock',
            'imagen' => 'Imagen',
            'imageFile' => 'Imagen de Producto',
        ];
    }

    /**
     * Gets query for [[DetallePedidos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDetallePedidos()
    {
        return $this->hasMany(DetallePedido::class, ['productos_id_producto' => 'id_producto']);
    }

}
