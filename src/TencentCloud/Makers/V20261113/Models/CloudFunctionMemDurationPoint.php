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
 * 云函数与 Agent 资源使用量时序点
 *
 * @method integer getTs() 获取<p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTs(integer $Ts) 设置<p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getSum() 获取<p>资源使用量（MB·ms）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSum(float $Sum) 设置<p>资源使用量（MB·ms）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getGbSeconds() 获取<p>计费口径 GB·s</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGbSeconds(float $GbSeconds) 设置<p>计费口径 GB·s</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CloudFunctionMemDurationPoint extends AbstractModel
{
    /**
     * @var integer <p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Ts;

    /**
     * @var float <p>资源使用量（MB·ms）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Sum;

    /**
     * @var float <p>计费口径 GB·s</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GbSeconds;

    /**
     * @param integer $Ts <p>桶起点 UTC 毫秒时间戳</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Sum <p>资源使用量（MB·ms）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $GbSeconds <p>计费口径 GB·s</p>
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

        if (array_key_exists("Sum",$param) and $param["Sum"] !== null) {
            $this->Sum = $param["Sum"];
        }

        if (array_key_exists("GbSeconds",$param) and $param["GbSeconds"] !== null) {
            $this->GbSeconds = $param["GbSeconds"];
        }
    }
}
