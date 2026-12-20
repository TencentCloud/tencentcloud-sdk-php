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
namespace TencentCloud\Cfw\V20190904\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CloseClusterNatFwSwitch请求参数结构体
 *
 * @method string getCcnId() 获取<p>云联网实例ID，可通过云联网 DescribeCcns 接口查询获取，或在云联网控制台查看</p>
 * @method void setCcnId(string $CcnId) 设置<p>云联网实例ID，可通过云联网 DescribeCcns 接口查询获取，或在云联网控制台查看</p>
 * @method string getNatInsId() 获取<p>NAT防火墙实例ID</p>
 * @method void setNatInsId(string $NatInsId) 设置<p>NAT防火墙实例ID</p>
 */
class CloseClusterNatFwSwitchRequest extends AbstractModel
{
    /**
     * @var string <p>云联网实例ID，可通过云联网 DescribeCcns 接口查询获取，或在云联网控制台查看</p>
     */
    public $CcnId;

    /**
     * @var string <p>NAT防火墙实例ID</p>
     */
    public $NatInsId;

    /**
     * @param string $CcnId <p>云联网实例ID，可通过云联网 DescribeCcns 接口查询获取，或在云联网控制台查看</p>
     * @param string $NatInsId <p>NAT防火墙实例ID</p>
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
        if (array_key_exists("CcnId",$param) and $param["CcnId"] !== null) {
            $this->CcnId = $param["CcnId"];
        }

        if (array_key_exists("NatInsId",$param) and $param["NatInsId"] !== null) {
            $this->NatInsId = $param["NatInsId"];
        }
    }
}
