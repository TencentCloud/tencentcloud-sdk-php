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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 独立容器网络配置
 *
 * @method boolean getEnabled() 获取<p>是否开启独立容器网络</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>是否开启独立容器网络</p>
 * @method string getContainerCidr() 获取<p>容器网段，IPv4 私有地址段标准 CIDR；开启时必填</p>
 * @method void setContainerCidr(string $ContainerCidr) 设置<p>容器网段，IPv4 私有地址段标准 CIDR；开启时必填</p>
 * @method string getRdmaCidr() 获取<p>RDMA 网段，IPv4 私有地址段标准 CIDR</p>
 * @method void setRdmaCidr(string $RdmaCidr) 设置<p>RDMA 网段，IPv4 私有地址段标准 CIDR</p>
 * @method array getRdmaDeviceList() 获取<p>RDMA 网卡（RDMA 设备名，如 mlx5_0）</p>
 * @method void setRdmaDeviceList(array $RdmaDeviceList) 设置<p>RDMA 网卡（RDMA 设备名，如 mlx5_0）</p>
 * @method array getContainerCidrConfigList() 获取<p>新字段：容器网段配置列表，最多 10 条；非空时以此为准，ContainerCidr 仅为兼容旧调用方保留</p>
 * @method void setContainerCidrConfigList(array $ContainerCidrConfigList) 设置<p>新字段：容器网段配置列表，最多 10 条；非空时以此为准，ContainerCidr 仅为兼容旧调用方保留</p>
 */
class ContainerNetworkConfig extends AbstractModel
{
    /**
     * @var boolean <p>是否开启独立容器网络</p>
     */
    public $Enabled;

    /**
     * @var string <p>容器网段，IPv4 私有地址段标准 CIDR；开启时必填</p>
     */
    public $ContainerCidr;

    /**
     * @var string <p>RDMA 网段，IPv4 私有地址段标准 CIDR</p>
     */
    public $RdmaCidr;

    /**
     * @var array <p>RDMA 网卡（RDMA 设备名，如 mlx5_0）</p>
     */
    public $RdmaDeviceList;

    /**
     * @var array <p>新字段：容器网段配置列表，最多 10 条；非空时以此为准，ContainerCidr 仅为兼容旧调用方保留</p>
     */
    public $ContainerCidrConfigList;

    /**
     * @param boolean $Enabled <p>是否开启独立容器网络</p>
     * @param string $ContainerCidr <p>容器网段，IPv4 私有地址段标准 CIDR；开启时必填</p>
     * @param string $RdmaCidr <p>RDMA 网段，IPv4 私有地址段标准 CIDR</p>
     * @param array $RdmaDeviceList <p>RDMA 网卡（RDMA 设备名，如 mlx5_0）</p>
     * @param array $ContainerCidrConfigList <p>新字段：容器网段配置列表，最多 10 条；非空时以此为准，ContainerCidr 仅为兼容旧调用方保留</p>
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("ContainerCidr",$param) and $param["ContainerCidr"] !== null) {
            $this->ContainerCidr = $param["ContainerCidr"];
        }

        if (array_key_exists("RdmaCidr",$param) and $param["RdmaCidr"] !== null) {
            $this->RdmaCidr = $param["RdmaCidr"];
        }

        if (array_key_exists("RdmaDeviceList",$param) and $param["RdmaDeviceList"] !== null) {
            $this->RdmaDeviceList = $param["RdmaDeviceList"];
        }

        if (array_key_exists("ContainerCidrConfigList",$param) and $param["ContainerCidrConfigList"] !== null) {
            $this->ContainerCidrConfigList = [];
            foreach ($param["ContainerCidrConfigList"] as $key => $value){
                $obj = new ContainerCidrConfig();
                $obj->deserialize($value);
                array_push($this->ContainerCidrConfigList, $obj);
            }
        }
    }
}
