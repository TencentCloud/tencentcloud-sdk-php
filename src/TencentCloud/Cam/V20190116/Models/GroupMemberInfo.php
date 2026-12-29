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
namespace TencentCloud\Cam\V20190116\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 用户组用户信息
 *
 * @method integer getUid() 获取<p>子用户 Uid。</p>
 * @method void setUid(integer $Uid) 设置<p>子用户 Uid。</p>
 * @method integer getUin() 获取<p>子用户 Uin。</p>
 * @method void setUin(integer $Uin) 设置<p>子用户 Uin。</p>
 * @method string getName() 获取<p>子用户名称。</p>
 * @method void setName(string $Name) 设置<p>子用户名称。</p>
 * @method string getPhoneNum() 获取<p>手机号。</p>
 * @method void setPhoneNum(string $PhoneNum) 设置<p>手机号。</p>
 * @method string getCountryCode() 获取<p>手机区域代码。</p>
 * @method void setCountryCode(string $CountryCode) 设置<p>手机区域代码。</p>
 * @method integer getPhoneFlag() 获取<p>是否已验证手机。0-未验证  1-验证</p>
 * @method void setPhoneFlag(integer $PhoneFlag) 设置<p>是否已验证手机。0-未验证  1-验证</p>
 * @method string getEmail() 获取<p>邮箱地址。</p>
 * @method void setEmail(string $Email) 设置<p>邮箱地址。</p>
 * @method integer getEmailFlag() 获取<p>是否已验证邮箱。0-未验证  1-验证</p>
 * @method void setEmailFlag(integer $EmailFlag) 设置<p>是否已验证邮箱。0-未验证  1-验证</p>
 * @method integer getUserType() 获取<p>用户类型。1-全局协作者 2-项目协作者 3-消息接收者</p>
 * @method void setUserType(integer $UserType) 设置<p>用户类型。1-全局协作者 2-项目协作者 3-消息接收者</p>
 * @method string getCreateTime() 获取<p>创建时间。</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间。</p>
 * @method integer getIsReceiverOwner() 获取<p>是否为主消息接收人。0-否 1-是</p>
 * @method void setIsReceiverOwner(integer $IsReceiverOwner) 设置<p>是否为主消息接收人。0-否 1-是</p>
 * @method string getRemark() 获取<p>昵称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRemark(string $Remark) 设置<p>昵称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getJoinTime() 获取<p>用户组员添加时间。</p>
 * @method void setJoinTime(string $JoinTime) 设置<p>用户组员添加时间。</p>
 */
class GroupMemberInfo extends AbstractModel
{
    /**
     * @var integer <p>子用户 Uid。</p>
     */
    public $Uid;

    /**
     * @var integer <p>子用户 Uin。</p>
     */
    public $Uin;

    /**
     * @var string <p>子用户名称。</p>
     */
    public $Name;

    /**
     * @var string <p>手机号。</p>
     */
    public $PhoneNum;

    /**
     * @var string <p>手机区域代码。</p>
     */
    public $CountryCode;

    /**
     * @var integer <p>是否已验证手机。0-未验证  1-验证</p>
     */
    public $PhoneFlag;

    /**
     * @var string <p>邮箱地址。</p>
     */
    public $Email;

    /**
     * @var integer <p>是否已验证邮箱。0-未验证  1-验证</p>
     */
    public $EmailFlag;

    /**
     * @var integer <p>用户类型。1-全局协作者 2-项目协作者 3-消息接收者</p>
     */
    public $UserType;

    /**
     * @var string <p>创建时间。</p>
     */
    public $CreateTime;

    /**
     * @var integer <p>是否为主消息接收人。0-否 1-是</p>
     */
    public $IsReceiverOwner;

    /**
     * @var string <p>昵称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Remark;

    /**
     * @var string <p>用户组员添加时间。</p>
     */
    public $JoinTime;

    /**
     * @param integer $Uid <p>子用户 Uid。</p>
     * @param integer $Uin <p>子用户 Uin。</p>
     * @param string $Name <p>子用户名称。</p>
     * @param string $PhoneNum <p>手机号。</p>
     * @param string $CountryCode <p>手机区域代码。</p>
     * @param integer $PhoneFlag <p>是否已验证手机。0-未验证  1-验证</p>
     * @param string $Email <p>邮箱地址。</p>
     * @param integer $EmailFlag <p>是否已验证邮箱。0-未验证  1-验证</p>
     * @param integer $UserType <p>用户类型。1-全局协作者 2-项目协作者 3-消息接收者</p>
     * @param string $CreateTime <p>创建时间。</p>
     * @param integer $IsReceiverOwner <p>是否为主消息接收人。0-否 1-是</p>
     * @param string $Remark <p>昵称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $JoinTime <p>用户组员添加时间。</p>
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
        if (array_key_exists("Uid",$param) and $param["Uid"] !== null) {
            $this->Uid = $param["Uid"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("PhoneNum",$param) and $param["PhoneNum"] !== null) {
            $this->PhoneNum = $param["PhoneNum"];
        }

        if (array_key_exists("CountryCode",$param) and $param["CountryCode"] !== null) {
            $this->CountryCode = $param["CountryCode"];
        }

        if (array_key_exists("PhoneFlag",$param) and $param["PhoneFlag"] !== null) {
            $this->PhoneFlag = $param["PhoneFlag"];
        }

        if (array_key_exists("Email",$param) and $param["Email"] !== null) {
            $this->Email = $param["Email"];
        }

        if (array_key_exists("EmailFlag",$param) and $param["EmailFlag"] !== null) {
            $this->EmailFlag = $param["EmailFlag"];
        }

        if (array_key_exists("UserType",$param) and $param["UserType"] !== null) {
            $this->UserType = $param["UserType"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("IsReceiverOwner",$param) and $param["IsReceiverOwner"] !== null) {
            $this->IsReceiverOwner = $param["IsReceiverOwner"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("JoinTime",$param) and $param["JoinTime"] !== null) {
            $this->JoinTime = $param["JoinTime"];
        }
    }
}
