<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 字段信息
 *
 * @method string getColName() 获取字段名
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColName(string $ColName) 设置字段名
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getColAttributeType() 获取字段属性类型: 0-DIMENSION 1-MEASURE
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColAttributeType(integer $ColAttributeType) 设置字段属性类型: 0-DIMENSION 1-MEASURE
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getColType() 获取字段类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColType(string $ColType) 设置字段类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getColDesc() 获取字段描述
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColDesc(string $ColDesc) 设置字段描述
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getPartitionCol() 获取是否分区字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPartitionCol(boolean $PartitionCol) 设置是否分区字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDictCodeId() 获取字典表ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDictCodeId(string $DictCodeId) 设置字典表ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDictCodeName() 获取字典表中文名
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDictCodeName(string $DictCodeName) 设置字典表中文名
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTimePrecision() 获取时间精度: 1-YEAR 2-MONTH 3-DAY 4-HOUR 5-MINUTE 6-SECOND 7-MILLISECOND 8-WEEK 9-QUARTER -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTimePrecision(integer $TimePrecision) 设置时间精度: 1-YEAR 2-MONTH 3-DAY 4-HOUR 5-MINUTE 6-SECOND 7-MILLISECOND 8-WEEK 9-QUARTER -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDimensionName() 获取关联维度标识
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDimensionName(string $DimensionName) 设置关联维度标识
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDimensionLabel() 获取关联维度名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDimensionLabel(string $DimensionLabel) 设置关联维度名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getSelected() 获取是否选中
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSelected(boolean $Selected) 设置是否选中
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsExpression() 获取是否表达式字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsExpression(boolean $IsExpression) 设置是否表达式字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getExpression() 获取表达式
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExpression(string $Expression) 设置表达式
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getExpressionId() 获取表达式字段ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExpressionId(string $ExpressionId) 设置表达式字段ID
注意：此字段可能返回 null，表示取不到有效值。
 */
class ColVO extends AbstractModel
{
    /**
     * @var string 字段名
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColName;

    /**
     * @var integer 字段属性类型: 0-DIMENSION 1-MEASURE
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColAttributeType;

    /**
     * @var string 字段类型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColType;

    /**
     * @var string 字段描述
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColDesc;

    /**
     * @var boolean 是否分区字段
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PartitionCol;

    /**
     * @var string 字典表ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DictCodeId;

    /**
     * @var string 字典表中文名
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DictCodeName;

    /**
     * @var integer 时间精度: 1-YEAR 2-MONTH 3-DAY 4-HOUR 5-MINUTE 6-SECOND 7-MILLISECOND 8-WEEK 9-QUARTER -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TimePrecision;

    /**
     * @var string 关联维度标识
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DimensionName;

    /**
     * @var string 关联维度名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DimensionLabel;

    /**
     * @var boolean 是否选中
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Selected;

    /**
     * @var boolean 是否表达式字段
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsExpression;

    /**
     * @var string 表达式
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Expression;

    /**
     * @var string 表达式字段ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ExpressionId;

    /**
     * @param string $ColName 字段名
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ColAttributeType 字段属性类型: 0-DIMENSION 1-MEASURE
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ColType 字段类型
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ColDesc 字段描述
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $PartitionCol 是否分区字段
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DictCodeId 字典表ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DictCodeName 字典表中文名
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TimePrecision 时间精度: 1-YEAR 2-MONTH 3-DAY 4-HOUR 5-MINUTE 6-SECOND 7-MILLISECOND 8-WEEK 9-QUARTER -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DimensionName 关联维度标识
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DimensionLabel 关联维度名称
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $Selected 是否选中
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsExpression 是否表达式字段
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Expression 表达式
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ExpressionId 表达式字段ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("ColName",$param) and $param["ColName"] !== null) {
            $this->ColName = $param["ColName"];
        }

        if (array_key_exists("ColAttributeType",$param) and $param["ColAttributeType"] !== null) {
            $this->ColAttributeType = $param["ColAttributeType"];
        }

        if (array_key_exists("ColType",$param) and $param["ColType"] !== null) {
            $this->ColType = $param["ColType"];
        }

        if (array_key_exists("ColDesc",$param) and $param["ColDesc"] !== null) {
            $this->ColDesc = $param["ColDesc"];
        }

        if (array_key_exists("PartitionCol",$param) and $param["PartitionCol"] !== null) {
            $this->PartitionCol = $param["PartitionCol"];
        }

        if (array_key_exists("DictCodeId",$param) and $param["DictCodeId"] !== null) {
            $this->DictCodeId = $param["DictCodeId"];
        }

        if (array_key_exists("DictCodeName",$param) and $param["DictCodeName"] !== null) {
            $this->DictCodeName = $param["DictCodeName"];
        }

        if (array_key_exists("TimePrecision",$param) and $param["TimePrecision"] !== null) {
            $this->TimePrecision = $param["TimePrecision"];
        }

        if (array_key_exists("DimensionName",$param) and $param["DimensionName"] !== null) {
            $this->DimensionName = $param["DimensionName"];
        }

        if (array_key_exists("DimensionLabel",$param) and $param["DimensionLabel"] !== null) {
            $this->DimensionLabel = $param["DimensionLabel"];
        }

        if (array_key_exists("Selected",$param) and $param["Selected"] !== null) {
            $this->Selected = $param["Selected"];
        }

        if (array_key_exists("IsExpression",$param) and $param["IsExpression"] !== null) {
            $this->IsExpression = $param["IsExpression"];
        }

        if (array_key_exists("Expression",$param) and $param["Expression"] !== null) {
            $this->Expression = $param["Expression"];
        }

        if (array_key_exists("ExpressionId",$param) and $param["ExpressionId"] !== null) {
            $this->ExpressionId = $param["ExpressionId"];
        }
    }
}
