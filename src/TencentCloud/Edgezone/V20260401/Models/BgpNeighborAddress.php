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
namespace TencentCloud\Edgezone\V20260401\Models;
use TencentCloud\Common\AbstractModel;

/**
 * BgpNeighborAddress 是一个固定含 Ipv4/Ipv6 两个字段的对象，表示该实例BGP邻居地址（仅BGP模式有值，否则为null）。
 *
 * @method string getIpv4() 获取<p>公网IPv4</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIpv4(string $Ipv4) 设置<p>公网IPv4</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getIpv6() 获取<p>公网IPv6</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIpv6(string $Ipv6) 设置<p>公网IPv6</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class BgpNeighborAddress extends AbstractModel
{
    /**
     * @var string <p>公网IPv4</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Ipv4;

    /**
     * @var string <p>公网IPv6</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Ipv6;

    /**
     * @param string $Ipv4 <p>公网IPv4</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Ipv6 <p>公网IPv6</p>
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
        if (array_key_exists("Ipv4",$param) and $param["Ipv4"] !== null) {
            $this->Ipv4 = $param["Ipv4"];
        }

        if (array_key_exists("Ipv6",$param) and $param["Ipv6"] !== null) {
            $this->Ipv6 = $param["Ipv6"];
        }
    }
}
