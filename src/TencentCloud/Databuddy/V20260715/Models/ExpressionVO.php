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
 * 表达式字段
 *
 * @method string getColName() 获取字段名
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColName(string $ColName) 设置字段名
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getColType() 获取字段类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColType(string $ColType) 设置字段类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getExpression() 获取表达式
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExpression(string $Expression) 设置表达式
注意：此字段可能返回 null，表示取不到有效值。
 */
class ExpressionVO extends AbstractModel
{
    /**
     * @var string 字段名
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColName;

    /**
     * @var string 字段类型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColType;

    /**
     * @var string 表达式
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Expression;

    /**
     * @param string $ColName 字段名
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ColType 字段类型
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Expression 表达式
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

        if (array_key_exists("ColType",$param) and $param["ColType"] !== null) {
            $this->ColType = $param["ColType"];
        }

        if (array_key_exists("Expression",$param) and $param["Expression"] !== null) {
            $this->Expression = $param["Expression"];
        }
    }
}
