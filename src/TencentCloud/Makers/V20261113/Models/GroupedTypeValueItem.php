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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 分组时序曲线（如状态码分类或执行状态）
 *
 * @method string getType() 获取<p>分组标识，如 1XX~5XX 或 total/ok/exception</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setType(string $Type) 设置<p>分组标识，如 1XX~5XX 或 total/ok/exception</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLegend() 获取<p>曲线图例名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLegend(string $Legend) 设置<p>曲线图例名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTypeValue() 获取<p>该分组下的指标时序列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTypeValue(array $TypeValue) 设置<p>该分组下的指标时序列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class GroupedTypeValueItem extends AbstractModel
{
    /**
     * @var string <p>分组标识，如 1XX~5XX 或 total/ok/exception</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Type;

    /**
     * @var string <p>曲线图例名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Legend;

    /**
     * @var array <p>该分组下的指标时序列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TypeValue;

    /**
     * @param string $Type <p>分组标识，如 1XX~5XX 或 total/ok/exception</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Legend <p>曲线图例名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $TypeValue <p>该分组下的指标时序列表</p>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Legend",$param) and $param["Legend"] !== null) {
            $this->Legend = $param["Legend"];
        }

        if (array_key_exists("TypeValue",$param) and $param["TypeValue"] !== null) {
            $this->TypeValue = [];
            foreach ($param["TypeValue"] as $key => $value){
                $obj = new MetricTypeValue();
                $obj->deserialize($value);
                array_push($this->TypeValue, $obj);
            }
        }
    }
}
