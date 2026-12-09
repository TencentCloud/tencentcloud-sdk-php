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
 * 云函数与 Agent 最大值与均值时序点
 *
 * @method integer getTs() 获取<p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTs(integer $Ts) 设置<p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getMax() 获取<p>区间峰值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMax(float $Max) 设置<p>区间峰值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getAvg() 获取<p>区间均值，无调用时为 null</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAvg(float $Avg) 设置<p>区间均值，无调用时为 null</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CloudFunctionMaxAvgPoint extends AbstractModel
{
    /**
     * @var integer <p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Ts;

    /**
     * @var float <p>区间峰值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Max;

    /**
     * @var float <p>区间均值，无调用时为 null</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Avg;

    /**
     * @param integer $Ts <p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Max <p>区间峰值</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Avg <p>区间均值，无调用时为 null</p>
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
        if (array_key_exists("Ts",$param) and $param["Ts"] !== null) {
            $this->Ts = $param["Ts"];
        }

        if (array_key_exists("Max",$param) and $param["Max"] !== null) {
            $this->Max = $param["Max"];
        }

        if (array_key_exists("Avg",$param) and $param["Avg"] !== null) {
            $this->Avg = $param["Avg"];
        }
    }
}
