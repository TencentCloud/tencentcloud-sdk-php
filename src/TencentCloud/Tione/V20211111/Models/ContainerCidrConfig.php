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
 * 第三方资源组的一条容器网段配置
 *
 * @method string getName() 获取<p>名称</p>
 * @method void setName(string $Name) 设置<p>名称</p>
 * @method array getContainerCidrList() 获取<p>容器网段列表，1-10 个，IPv4 私有地址段标准 CIDR，掩码 /16-/28</p>
 * @method void setContainerCidrList(array $ContainerCidrList) 设置<p>容器网段列表，1-10 个，IPv4 私有地址段标准 CIDR，掩码 /16-/28</p>
 * @method array getExcludeIpList() 获取<p>排除 IP 列表，最多 50 条，单个 IP 或 CIDR，需落在本条容器网段内</p>
 * @method void setExcludeIpList(array $ExcludeIpList) 设置<p>排除 IP 列表，最多 50 条，单个 IP 或 CIDR，需落在本条容器网段内</p>
 * @method string getNodeScope() 获取<p>适用节点范围：ALL（全部节点，含后续新增）/ SPECIFIED（指定节点 IP 范围）</p>
 * @method void setNodeScope(string $NodeScope) 设置<p>适用节点范围：ALL（全部节点，含后续新增）/ SPECIFIED（指定节点 IP 范围）</p>
 * @method array getNodeIpRangeList() 获取<p>适用节点 IP 范围，单个 IP 或 CIDR；NodeScope=SPECIFIED 时必填</p>
 * @method void setNodeIpRangeList(array $NodeIpRangeList) 设置<p>适用节点 IP 范围，单个 IP 或 CIDR；NodeScope=SPECIFIED 时必填</p>
 */
class ContainerCidrConfig extends AbstractModel
{
    /**
     * @var string <p>名称</p>
     */
    public $Name;

    /**
     * @var array <p>容器网段列表，1-10 个，IPv4 私有地址段标准 CIDR，掩码 /16-/28</p>
     */
    public $ContainerCidrList;

    /**
     * @var array <p>排除 IP 列表，最多 50 条，单个 IP 或 CIDR，需落在本条容器网段内</p>
     */
    public $ExcludeIpList;

    /**
     * @var string <p>适用节点范围：ALL（全部节点，含后续新增）/ SPECIFIED（指定节点 IP 范围）</p>
     */
    public $NodeScope;

    /**
     * @var array <p>适用节点 IP 范围，单个 IP 或 CIDR；NodeScope=SPECIFIED 时必填</p>
     */
    public $NodeIpRangeList;

    /**
     * @param string $Name <p>名称</p>
     * @param array $ContainerCidrList <p>容器网段列表，1-10 个，IPv4 私有地址段标准 CIDR，掩码 /16-/28</p>
     * @param array $ExcludeIpList <p>排除 IP 列表，最多 50 条，单个 IP 或 CIDR，需落在本条容器网段内</p>
     * @param string $NodeScope <p>适用节点范围：ALL（全部节点，含后续新增）/ SPECIFIED（指定节点 IP 范围）</p>
     * @param array $NodeIpRangeList <p>适用节点 IP 范围，单个 IP 或 CIDR；NodeScope=SPECIFIED 时必填</p>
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

        if (array_key_exists("ContainerCidrList",$param) and $param["ContainerCidrList"] !== null) {
            $this->ContainerCidrList = $param["ContainerCidrList"];
        }

        if (array_key_exists("ExcludeIpList",$param) and $param["ExcludeIpList"] !== null) {
            $this->ExcludeIpList = $param["ExcludeIpList"];
        }

        if (array_key_exists("NodeScope",$param) and $param["NodeScope"] !== null) {
            $this->NodeScope = $param["NodeScope"];
        }

        if (array_key_exists("NodeIpRangeList",$param) and $param["NodeIpRangeList"] !== null) {
            $this->NodeIpRangeList = $param["NodeIpRangeList"];
        }
    }
}
