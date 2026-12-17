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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateInstanceAccount请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method string getName() 获取<p>账号名，长度 1-32 个字符。同一实例下同名同可登录主机的账号不允许重复创建，重复时返回 InvalidParameterValue.AccountExists</p>
 * @method void setName(string $Name) 设置<p>账号名，长度 1-32 个字符。同一实例下同名同可登录主机的账号不允许重复创建，重复时返回 InvalidParameterValue.AccountExists</p>
 * @method string getPassword() 获取<p>账号密码，长度 8-64 个字符。复杂度不做前置校验，由引擎的密码策略决定，不合规时返回 FailedOperation.DownstreamError</p>
 * @method void setPassword(string $Password) 设置<p>账号密码，长度 8-64 个字符。复杂度不做前置校验，由引擎的密码策略决定，不合规时返回 FailedOperation.DownstreamError</p>
 * @method string getHost() 获取<p>可登录主机，默认 %（不限制来源）。传具体主机时仅该主机可登录</p>
 * @method void setHost(string $Host) 设置<p>可登录主机，默认 %（不限制来源）。传具体主机时仅该主机可登录</p>
 */
class CreateInstanceAccountRequest extends AbstractModel
{
    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var string <p>账号名，长度 1-32 个字符。同一实例下同名同可登录主机的账号不允许重复创建，重复时返回 InvalidParameterValue.AccountExists</p>
     */
    public $Name;

    /**
     * @var string <p>账号密码，长度 8-64 个字符。复杂度不做前置校验，由引擎的密码策略决定，不合规时返回 FailedOperation.DownstreamError</p>
     */
    public $Password;

    /**
     * @var string <p>可登录主机，默认 %（不限制来源）。传具体主机时仅该主机可登录</p>
     */
    public $Host;

    /**
     * @param string $InstanceId <p>实例ID</p>
     * @param string $Name <p>账号名，长度 1-32 个字符。同一实例下同名同可登录主机的账号不允许重复创建，重复时返回 InvalidParameterValue.AccountExists</p>
     * @param string $Password <p>账号密码，长度 8-64 个字符。复杂度不做前置校验，由引擎的密码策略决定，不合规时返回 FailedOperation.DownstreamError</p>
     * @param string $Host <p>可登录主机，默认 %（不限制来源）。传具体主机时仅该主机可登录</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Password",$param) and $param["Password"] !== null) {
            $this->Password = $param["Password"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }
    }
}
