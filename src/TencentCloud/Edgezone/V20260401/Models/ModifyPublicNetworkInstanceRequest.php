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
 * ModifyPublicNetworkInstance请求参数结构体
 *
 * @method string getNetworkInstanceId() 获取<p>公网实例 ID</p>
 * @method void setNetworkInstanceId(string $NetworkInstanceId) 设置<p>公网实例 ID</p>
 * @method string getNetworkInstanceName() 获取<p>新实例名称</p>
 * @method void setNetworkInstanceName(string $NetworkInstanceName) 设置<p>新实例名称</p>
 * @method integer getBandwidth() 获取<p>新带宽</p>
 * @method void setBandwidth(integer $Bandwidth) 设置<p>新带宽</p>
 * @method integer getBgpAsNumber() 获取<p>BGP AS号，仅BGP模式实例可修改，仅允许无服务器时修改</p>
 * @method void setBgpAsNumber(integer $BgpAsNumber) 设置<p>BGP AS号，仅BGP模式实例可修改，仅允许无服务器时修改</p>
 * @method string getBgpPassword() 获取<p>BGP认证密码，传空字符串表示清除密码，仅BGP模式实例可修改，仅允许无服务器时修改</p>
 * @method void setBgpPassword(string $BgpPassword) 设置<p>BGP认证密码，传空字符串表示清除密码，仅BGP模式实例可修改，仅允许无服务器时修改</p>
 * @method integer getOspfAreaId() 获取<p>OSPF Area ID，十进制整数。下发时转成点分格式（如 100 → 0.0.0.100），用于 OSPFv2/OSPFv3 接口的 area 配置</p>
 * @method void setOspfAreaId(integer $OspfAreaId) 设置<p>OSPF Area ID，十进制整数。下发时转成点分格式（如 100 → 0.0.0.100），用于 OSPFv2/OSPFv3 接口的 area 配置</p>
 * @method integer getOspfHelloInterval() 获取<p>OSPF hello 报文间隔（秒）。dead 间隔不单独入参，由它派生：dead = hello × 10</p>
 * @method void setOspfHelloInterval(integer $OspfHelloInterval) 设置<p>OSPF hello 报文间隔（秒）。dead 间隔不单独入参，由它派生：dead = hello × 10</p>
 */
class ModifyPublicNetworkInstanceRequest extends AbstractModel
{
    /**
     * @var string <p>公网实例 ID</p>
     */
    public $NetworkInstanceId;

    /**
     * @var string <p>新实例名称</p>
     */
    public $NetworkInstanceName;

    /**
     * @var integer <p>新带宽</p>
     */
    public $Bandwidth;

    /**
     * @var integer <p>BGP AS号，仅BGP模式实例可修改，仅允许无服务器时修改</p>
     */
    public $BgpAsNumber;

    /**
     * @var string <p>BGP认证密码，传空字符串表示清除密码，仅BGP模式实例可修改，仅允许无服务器时修改</p>
     */
    public $BgpPassword;

    /**
     * @var integer <p>OSPF Area ID，十进制整数。下发时转成点分格式（如 100 → 0.0.0.100），用于 OSPFv2/OSPFv3 接口的 area 配置</p>
     */
    public $OspfAreaId;

    /**
     * @var integer <p>OSPF hello 报文间隔（秒）。dead 间隔不单独入参，由它派生：dead = hello × 10</p>
     */
    public $OspfHelloInterval;

    /**
     * @param string $NetworkInstanceId <p>公网实例 ID</p>
     * @param string $NetworkInstanceName <p>新实例名称</p>
     * @param integer $Bandwidth <p>新带宽</p>
     * @param integer $BgpAsNumber <p>BGP AS号，仅BGP模式实例可修改，仅允许无服务器时修改</p>
     * @param string $BgpPassword <p>BGP认证密码，传空字符串表示清除密码，仅BGP模式实例可修改，仅允许无服务器时修改</p>
     * @param integer $OspfAreaId <p>OSPF Area ID，十进制整数。下发时转成点分格式（如 100 → 0.0.0.100），用于 OSPFv2/OSPFv3 接口的 area 配置</p>
     * @param integer $OspfHelloInterval <p>OSPF hello 报文间隔（秒）。dead 间隔不单独入参，由它派生：dead = hello × 10</p>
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
        if (array_key_exists("NetworkInstanceId",$param) and $param["NetworkInstanceId"] !== null) {
            $this->NetworkInstanceId = $param["NetworkInstanceId"];
        }

        if (array_key_exists("NetworkInstanceName",$param) and $param["NetworkInstanceName"] !== null) {
            $this->NetworkInstanceName = $param["NetworkInstanceName"];
        }

        if (array_key_exists("Bandwidth",$param) and $param["Bandwidth"] !== null) {
            $this->Bandwidth = $param["Bandwidth"];
        }

        if (array_key_exists("BgpAsNumber",$param) and $param["BgpAsNumber"] !== null) {
            $this->BgpAsNumber = $param["BgpAsNumber"];
        }

        if (array_key_exists("BgpPassword",$param) and $param["BgpPassword"] !== null) {
            $this->BgpPassword = $param["BgpPassword"];
        }

        if (array_key_exists("OspfAreaId",$param) and $param["OspfAreaId"] !== null) {
            $this->OspfAreaId = $param["OspfAreaId"];
        }

        if (array_key_exists("OspfHelloInterval",$param) and $param["OspfHelloInterval"] !== null) {
            $this->OspfHelloInterval = $param["OspfHelloInterval"];
        }
    }
}
