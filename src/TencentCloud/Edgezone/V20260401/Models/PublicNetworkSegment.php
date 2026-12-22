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
 * 公网网段信息，包含网段cidr和网关ip
 *
 * @method string getCidr() 获取<p>网段Cidr</p>
 * @method void setCidr(string $Cidr) 设置<p>网段Cidr</p>
 * @method string getGateway() 获取<p>网关Ip</p>
 * @method void setGateway(string $Gateway) 设置<p>网关Ip</p>
 * @method integer getVlanId() 获取<p>VlanId</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVlanId(integer $VlanId) 设置<p>VlanId</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class PublicNetworkSegment extends AbstractModel
{
    /**
     * @var string <p>网段Cidr</p>
     */
    public $Cidr;

    /**
     * @var string <p>网关Ip</p>
     */
    public $Gateway;

    /**
     * @var integer <p>VlanId</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VlanId;

    /**
     * @param string $Cidr <p>网段Cidr</p>
     * @param string $Gateway <p>网关Ip</p>
     * @param integer $VlanId <p>VlanId</p>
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
        if (array_key_exists("Cidr",$param) and $param["Cidr"] !== null) {
            $this->Cidr = $param["Cidr"];
        }

        if (array_key_exists("Gateway",$param) and $param["Gateway"] !== null) {
            $this->Gateway = $param["Gateway"];
        }

        if (array_key_exists("VlanId",$param) and $param["VlanId"] !== null) {
            $this->VlanId = $param["VlanId"];
        }
    }
}
