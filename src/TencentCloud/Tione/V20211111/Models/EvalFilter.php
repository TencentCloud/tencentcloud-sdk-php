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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * EvalFilter
 *
 * @method string getName() 获取过滤字段名称	
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置过滤字段名称	
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getValues() 获取过滤字段取值	
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setValues(array $Values) 设置过滤字段取值	
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getNegative() 获取是否开启反向查询
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNegative(boolean $Negative) 设置是否开启反向查询
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getFuzzy() 获取是否开启模糊匹配	
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFuzzy(boolean $Fuzzy) 设置是否开启模糊匹配	
注意：此字段可能返回 null，表示取不到有效值。
 */
class EvalFilter extends AbstractModel
{
    /**
     * @var string 过滤字段名称	
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var array 过滤字段取值	
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Values;

    /**
     * @var boolean 是否开启反向查询
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Negative;

    /**
     * @var boolean 是否开启模糊匹配	
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Fuzzy;

    /**
     * @param string $Name 过滤字段名称	
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Values 过滤字段取值	
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $Negative 是否开启反向查询
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $Fuzzy 是否开启模糊匹配	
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Values",$param) and $param["Values"] !== null) {
            $this->Values = $param["Values"];
        }

        if (array_key_exists("Negative",$param) and $param["Negative"] !== null) {
            $this->Negative = $param["Negative"];
        }

        if (array_key_exists("Fuzzy",$param) and $param["Fuzzy"] !== null) {
            $this->Fuzzy = $param["Fuzzy"];
        }
    }
}
