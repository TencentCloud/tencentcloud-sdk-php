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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyAuthUser请求参数结构体
 *
 * @method string getEnvId() 获取<p>环境id</p>
 * @method void setEnvId(string $EnvId) 设置<p>环境id</p>
 * @method string getId() 获取<p>用户UUID</p>
 * @method void setId(string $Id) 设置<p>用户UUID</p>
 * @method string getEmail() 获取<p>邮箱(可选)</p>
 * @method void setEmail(string $Email) 设置<p>邮箱(可选)</p>
 * @method string getPhone() 获取<p>手机号(可选)</p>
 * @method void setPhone(string $Phone) 设置<p>手机号(可选)</p>
 * @method string getPassword() 获取<p>密码(可选)</p>
 * @method void setPassword(string $Password) 设置<p>密码(可选)</p>
 * @method boolean getEmailConfirm() 获取<p>直接标记邮箱已确认</p>
 * @method void setEmailConfirm(boolean $EmailConfirm) 设置<p>直接标记邮箱已确认</p>
 * @method boolean getPhoneConfirm() 获取<p>直接标记手机已确认</p>
 * @method void setPhoneConfirm(boolean $PhoneConfirm) 设置<p>直接标记手机已确认</p>
 * @method string getUserMetadata() 获取<p>用户自定义资料。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;username&quot;:&quot;alice&quot;}</p>
 * @method void setUserMetadata(string $UserMetadata) 设置<p>用户自定义资料。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;username&quot;:&quot;alice&quot;}</p>
 * @method string getAppMetadata() 获取<p>管理员维度metadata(用户不可改)。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;role&quot;:&quot;admin&quot;}</p>
 * @method void setAppMetadata(string $AppMetadata) 设置<p>管理员维度metadata(用户不可改)。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;role&quot;:&quot;admin&quot;}</p>
 * @method string getBanDuration() 获取<p>封禁时长：&quot;876000h&quot;=永久封禁；&quot;none&quot;=解封。最大 32 字符。</p>
 * @method void setBanDuration(string $BanDuration) 设置<p>封禁时长：&quot;876000h&quot;=永久封禁；&quot;none&quot;=解封。最大 32 字符。</p>
 */
class ModifyAuthUserRequest extends AbstractModel
{
    /**
     * @var string <p>环境id</p>
     */
    public $EnvId;

    /**
     * @var string <p>用户UUID</p>
     */
    public $Id;

    /**
     * @var string <p>邮箱(可选)</p>
     */
    public $Email;

    /**
     * @var string <p>手机号(可选)</p>
     */
    public $Phone;

    /**
     * @var string <p>密码(可选)</p>
     */
    public $Password;

    /**
     * @var boolean <p>直接标记邮箱已确认</p>
     */
    public $EmailConfirm;

    /**
     * @var boolean <p>直接标记手机已确认</p>
     */
    public $PhoneConfirm;

    /**
     * @var string <p>用户自定义资料。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;username&quot;:&quot;alice&quot;}</p>
     */
    public $UserMetadata;

    /**
     * @var string <p>管理员维度metadata(用户不可改)。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;role&quot;:&quot;admin&quot;}</p>
     */
    public $AppMetadata;

    /**
     * @var string <p>封禁时长：&quot;876000h&quot;=永久封禁；&quot;none&quot;=解封。最大 32 字符。</p>
     */
    public $BanDuration;

    /**
     * @param string $EnvId <p>环境id</p>
     * @param string $Id <p>用户UUID</p>
     * @param string $Email <p>邮箱(可选)</p>
     * @param string $Phone <p>手机号(可选)</p>
     * @param string $Password <p>密码(可选)</p>
     * @param boolean $EmailConfirm <p>直接标记邮箱已确认</p>
     * @param boolean $PhoneConfirm <p>直接标记手机已确认</p>
     * @param string $UserMetadata <p>用户自定义资料。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;username&quot;:&quot;alice&quot;}</p>
     * @param string $AppMetadata <p>管理员维度metadata(用户不可改)。因云API不支持对象类型，此处传 JSON 字符串，如 {&quot;role&quot;:&quot;admin&quot;}</p>
     * @param string $BanDuration <p>封禁时长：&quot;876000h&quot;=永久封禁；&quot;none&quot;=解封。最大 32 字符。</p>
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
        if (array_key_exists("EnvId",$param) and $param["EnvId"] !== null) {
            $this->EnvId = $param["EnvId"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Email",$param) and $param["Email"] !== null) {
            $this->Email = $param["Email"];
        }

        if (array_key_exists("Phone",$param) and $param["Phone"] !== null) {
            $this->Phone = $param["Phone"];
        }

        if (array_key_exists("Password",$param) and $param["Password"] !== null) {
            $this->Password = $param["Password"];
        }

        if (array_key_exists("EmailConfirm",$param) and $param["EmailConfirm"] !== null) {
            $this->EmailConfirm = $param["EmailConfirm"];
        }

        if (array_key_exists("PhoneConfirm",$param) and $param["PhoneConfirm"] !== null) {
            $this->PhoneConfirm = $param["PhoneConfirm"];
        }

        if (array_key_exists("UserMetadata",$param) and $param["UserMetadata"] !== null) {
            $this->UserMetadata = $param["UserMetadata"];
        }

        if (array_key_exists("AppMetadata",$param) and $param["AppMetadata"] !== null) {
            $this->AppMetadata = $param["AppMetadata"];
        }

        if (array_key_exists("BanDuration",$param) and $param["BanDuration"] !== null) {
            $this->BanDuration = $param["BanDuration"];
        }
    }
}
