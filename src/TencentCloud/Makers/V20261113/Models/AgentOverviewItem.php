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
 * Agent 概览指标卡
 *
 * @method string getKey() 获取<p>指标标识，如 agent_call、model_call、model_error_rate、model_avg_latency、token_total、avg_token_per_model</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setKey(string $Key) 设置<p>指标标识，如 agent_call、model_call、model_error_rate、model_avg_latency、token_total、avg_token_per_model</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLabel() 获取<p>指标展示名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLabel(string $Label) 设置<p>指标展示名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getValue() 获取<p>指标数值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setValue(float $Value) 设置<p>指标数值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUnit() 获取<p>单位，如 %、s</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUnit(string $Unit) 设置<p>单位，如 %、s</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getYoy() 获取<p>环比/同比变化百分比</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setYoy(float $Yoy) 设置<p>环比/同比变化百分比</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDeltaSemantic() 获取<p>变化语义：higherIsBetter 或 lowerIsBetter</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDeltaSemantic(string $DeltaSemantic) 设置<p>变化语义：higherIsBetter 或 lowerIsBetter</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class AgentOverviewItem extends AbstractModel
{
    /**
     * @var string <p>指标标识，如 agent_call、model_call、model_error_rate、model_avg_latency、token_total、avg_token_per_model</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Key;

    /**
     * @var string <p>指标展示名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Label;

    /**
     * @var float <p>指标数值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Value;

    /**
     * @var string <p>单位，如 %、s</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Unit;

    /**
     * @var float <p>环比/同比变化百分比</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Yoy;

    /**
     * @var string <p>变化语义：higherIsBetter 或 lowerIsBetter</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DeltaSemantic;

    /**
     * @param string $Key <p>指标标识，如 agent_call、model_call、model_error_rate、model_avg_latency、token_total、avg_token_per_model</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Label <p>指标展示名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Value <p>指标数值</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Unit <p>单位，如 %、s</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Yoy <p>环比/同比变化百分比</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DeltaSemantic <p>变化语义：higherIsBetter 或 lowerIsBetter</p>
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("Unit",$param) and $param["Unit"] !== null) {
            $this->Unit = $param["Unit"];
        }

        if (array_key_exists("Yoy",$param) and $param["Yoy"] !== null) {
            $this->Yoy = $param["Yoy"];
        }

        if (array_key_exists("DeltaSemantic",$param) and $param["DeltaSemantic"] !== null) {
            $this->DeltaSemantic = $param["DeltaSemantic"];
        }
    }
}
