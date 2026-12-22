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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 当前生效的客户端自定义运行策略参数
 *
 * @method integer getCpu() 获取<p>CPU 限制</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCpu(integer $Cpu) 设置<p>CPU 限制</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMemory() 获取<p>内存限制（MB）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMemory(integer $Memory) 设置<p>内存限制（MB）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getNetworkPps() 获取<p>网络包速率限制（pps）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNetworkPps(integer $NetworkPps) 设置<p>网络包速率限制（pps）</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CsipRunModeCustomPolicyInfo extends AbstractModel
{
    /**
     * @var integer <p>CPU 限制</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Cpu;

    /**
     * @var integer <p>内存限制（MB）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Memory;

    /**
     * @var integer <p>网络包速率限制（pps）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NetworkPps;

    /**
     * @param integer $Cpu <p>CPU 限制</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Memory <p>内存限制（MB）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $NetworkPps <p>网络包速率限制（pps）</p>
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
        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("NetworkPps",$param) and $param["NetworkPps"] !== null) {
            $this->NetworkPps = $param["NetworkPps"];
        }
    }
}
