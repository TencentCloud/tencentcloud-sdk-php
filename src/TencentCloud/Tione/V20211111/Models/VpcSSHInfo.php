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
 * Notebook SSH配置私有连接详细信息
 *
 * @method string getVpcId() 获取vpc id
 * @method void setVpcId(string $VpcId) 设置vpc id
 * @method string getSubnetId() 获取子网Id
 * @method void setSubnetId(string $SubnetId) 设置子网Id
 * @method string getMappingDomain() 获取用户自定义映射域名
 * @method void setMappingDomain(string $MappingDomain) 设置用户自定义映射域名
 * @method string getPrivateLinkVip() 获取终端节点VIP
 * @method void setPrivateLinkVip(string $PrivateLinkVip) 设置终端节点VIP
 * @method integer getPort() 获取SSH端口
 * @method void setPort(integer $Port) 设置SSH端口
 * @method string getLoginCommand() 获取ssh访问命令
 * @method void setLoginCommand(string $LoginCommand) 设置ssh访问命令
 */
class VpcSSHInfo extends AbstractModel
{
    /**
     * @var string vpc id
     */
    public $VpcId;

    /**
     * @var string 子网Id
     */
    public $SubnetId;

    /**
     * @var string 用户自定义映射域名
     */
    public $MappingDomain;

    /**
     * @var string 终端节点VIP
     */
    public $PrivateLinkVip;

    /**
     * @var integer SSH端口
     */
    public $Port;

    /**
     * @var string ssh访问命令
     */
    public $LoginCommand;

    /**
     * @param string $VpcId vpc id
     * @param string $SubnetId 子网Id
     * @param string $MappingDomain 用户自定义映射域名
     * @param string $PrivateLinkVip 终端节点VIP
     * @param integer $Port SSH端口
     * @param string $LoginCommand ssh访问命令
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
        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("MappingDomain",$param) and $param["MappingDomain"] !== null) {
            $this->MappingDomain = $param["MappingDomain"];
        }

        if (array_key_exists("PrivateLinkVip",$param) and $param["PrivateLinkVip"] !== null) {
            $this->PrivateLinkVip = $param["PrivateLinkVip"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("LoginCommand",$param) and $param["LoginCommand"] !== null) {
            $this->LoginCommand = $param["LoginCommand"];
        }
    }
}
