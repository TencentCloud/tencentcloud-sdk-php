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
 * Agent 图表数据点
 *
 * @method integer getName() 获取<p>Unix 秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(integer $Name) 设置<p>Unix 秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getData() 获取<p>指标值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setData(float $Data) 设置<p>指标值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getType() 获取<p>多曲线场景下的序列名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setType(string $Type) 设置<p>多曲线场景下的序列名</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class AgentMetricPoint extends AbstractModel
{
    /**
     * @var integer <p>Unix 秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var float <p>指标值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Data;

    /**
     * @var string <p>多曲线场景下的序列名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Type;

    /**
     * @param integer $Name <p>Unix 秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Data <p>指标值</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Type <p>多曲线场景下的序列名</p>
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

        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = $param["Data"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
