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
 * 第三方节点
 *
 * @method string getIp() 获取<p>节点ip</p>
 * @method void setIp(string $Ip) 设置<p>节点ip</p>
 * @method string getPort() 获取<p>ssh登录端口号</p>
 * @method void setPort(string $Port) 设置<p>ssh登录端口号</p>
 * @method string getUser() 获取<p>ssh登录用户名</p>
 * @method void setUser(string $User) 设置<p>ssh登录用户名</p>
 * @method string getPassword() 获取<p>ssh登录用户密码</p>
 * @method void setPassword(string $Password) 设置<p>ssh登录用户密码</p>
 * @method string getKeyId() 获取<p>kms加密秘钥ID</p>
 * @method void setKeyId(string $KeyId) 设置<p>kms加密秘钥ID</p>
 * @method string getName() 获取<p>节点名称</p>
 * @method void setName(string $Name) 设置<p>节点名称</p>
 * @method string getAcceleratorType() 获取<p>异构加速器类型，可选值NVIDIA、AMD、DCU、XPU、ZIXIAO等</p>
 * @method void setAcceleratorType(string $AcceleratorType) 设置<p>异构加速器类型，可选值NVIDIA、AMD、DCU、XPU、ZIXIAO等</p>
 * @method boolean getEnableHugePages() 获取<p>节点是否开启大页(目前仅服务内网版)</p><p>默认值：false</p>
 * @method void setEnableHugePages(boolean $EnableHugePages) 设置<p>节点是否开启大页(目前仅服务内网版)</p><p>默认值：false</p>
 */
class ExternalNode extends AbstractModel
{
    /**
     * @var string <p>节点ip</p>
     */
    public $Ip;

    /**
     * @var string <p>ssh登录端口号</p>
     */
    public $Port;

    /**
     * @var string <p>ssh登录用户名</p>
     */
    public $User;

    /**
     * @var string <p>ssh登录用户密码</p>
     */
    public $Password;

    /**
     * @var string <p>kms加密秘钥ID</p>
     */
    public $KeyId;

    /**
     * @var string <p>节点名称</p>
     */
    public $Name;

    /**
     * @var string <p>异构加速器类型，可选值NVIDIA、AMD、DCU、XPU、ZIXIAO等</p>
     */
    public $AcceleratorType;

    /**
     * @var boolean <p>节点是否开启大页(目前仅服务内网版)</p><p>默认值：false</p>
     */
    public $EnableHugePages;

    /**
     * @param string $Ip <p>节点ip</p>
     * @param string $Port <p>ssh登录端口号</p>
     * @param string $User <p>ssh登录用户名</p>
     * @param string $Password <p>ssh登录用户密码</p>
     * @param string $KeyId <p>kms加密秘钥ID</p>
     * @param string $Name <p>节点名称</p>
     * @param string $AcceleratorType <p>异构加速器类型，可选值NVIDIA、AMD、DCU、XPU、ZIXIAO等</p>
     * @param boolean $EnableHugePages <p>节点是否开启大页(目前仅服务内网版)</p><p>默认值：false</p>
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
        if (array_key_exists("Ip",$param) and $param["Ip"] !== null) {
            $this->Ip = $param["Ip"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }

        if (array_key_exists("Password",$param) and $param["Password"] !== null) {
            $this->Password = $param["Password"];
        }

        if (array_key_exists("KeyId",$param) and $param["KeyId"] !== null) {
            $this->KeyId = $param["KeyId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("AcceleratorType",$param) and $param["AcceleratorType"] !== null) {
            $this->AcceleratorType = $param["AcceleratorType"];
        }

        if (array_key_exists("EnableHugePages",$param) and $param["EnableHugePages"] !== null) {
            $this->EnableHugePages = $param["EnableHugePages"];
        }
    }
}
