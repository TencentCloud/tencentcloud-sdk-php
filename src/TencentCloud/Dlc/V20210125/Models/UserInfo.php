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
namespace TencentCloud\Dlc\V20210125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 授权用户信息
 *
 * @method string getUserId() 获取<p>用户Id，和子用户uin相同</p>
 * @method void setUserId(string $UserId) 设置<p>用户Id，和子用户uin相同</p>
 * @method string getUserDescription() 获取<p>用户描述信息，方便区分不同用户</p>
 * @method void setUserDescription(string $UserDescription) 设置<p>用户描述信息，方便区分不同用户</p>
 * @method array getPolicySet() 获取<p>单独给用户绑定的权限集合</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPolicySet(array $PolicySet) 设置<p>单独给用户绑定的权限集合</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreator() 获取<p>当前用户的创建者</p>
 * @method void setCreator(string $Creator) 设置<p>当前用户的创建者</p>
 * @method string getCreateTime() 获取<p>创建时间，格式如2021-07-28 16:19:32</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间，格式如2021-07-28 16:19:32</p>
 * @method array getWorkGroupSet() 获取<p>关联的工作组集合</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setWorkGroupSet(array $WorkGroupSet) 设置<p>关联的工作组集合</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsOwner() 获取<p>是否是主账号</p>
 * @method void setIsOwner(boolean $IsOwner) 设置<p>是否是主账号</p>
 * @method string getUserType() 获取<p>用户类型。ADMIN：管理员 COMMON：普通用户。</p>
 * @method void setUserType(string $UserType) 设置<p>用户类型。ADMIN：管理员 COMMON：普通用户。</p>
 * @method string getUserAlias() 获取<p>用户别名</p>
 * @method void setUserAlias(string $UserAlias) 设置<p>用户别名</p>
 * @method string getAccountType() 获取<p>账号类型</p>
 * @method void setAccountType(string $AccountType) 设置<p>账号类型</p>
 * @method integer getPolicySetLength() 获取<p>policy集合长度</p><p>单位：个</p><p>默认值：1</p>
 * @method void setPolicySetLength(integer $PolicySetLength) 设置<p>policy集合长度</p><p>单位：个</p><p>默认值：1</p>
 * @method integer getWorkGroupSetLength() 获取<p>workgroup集合长度</p><p>单位：个</p><p>默认值：1</p>
 * @method void setWorkGroupSetLength(integer $WorkGroupSetLength) 设置<p>workgroup集合长度</p><p>单位：个</p><p>默认值：1</p>
 */
class UserInfo extends AbstractModel
{
    /**
     * @var string <p>用户Id，和子用户uin相同</p>
     */
    public $UserId;

    /**
     * @var string <p>用户描述信息，方便区分不同用户</p>
     */
    public $UserDescription;

    /**
     * @var array <p>单独给用户绑定的权限集合</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PolicySet;

    /**
     * @var string <p>当前用户的创建者</p>
     */
    public $Creator;

    /**
     * @var string <p>创建时间，格式如2021-07-28 16:19:32</p>
     */
    public $CreateTime;

    /**
     * @var array <p>关联的工作组集合</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $WorkGroupSet;

    /**
     * @var boolean <p>是否是主账号</p>
     */
    public $IsOwner;

    /**
     * @var string <p>用户类型。ADMIN：管理员 COMMON：普通用户。</p>
     */
    public $UserType;

    /**
     * @var string <p>用户别名</p>
     */
    public $UserAlias;

    /**
     * @var string <p>账号类型</p>
     */
    public $AccountType;

    /**
     * @var integer <p>policy集合长度</p><p>单位：个</p><p>默认值：1</p>
     */
    public $PolicySetLength;

    /**
     * @var integer <p>workgroup集合长度</p><p>单位：个</p><p>默认值：1</p>
     */
    public $WorkGroupSetLength;

    /**
     * @param string $UserId <p>用户Id，和子用户uin相同</p>
     * @param string $UserDescription <p>用户描述信息，方便区分不同用户</p>
     * @param array $PolicySet <p>单独给用户绑定的权限集合</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Creator <p>当前用户的创建者</p>
     * @param string $CreateTime <p>创建时间，格式如2021-07-28 16:19:32</p>
     * @param array $WorkGroupSet <p>关联的工作组集合</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsOwner <p>是否是主账号</p>
     * @param string $UserType <p>用户类型。ADMIN：管理员 COMMON：普通用户。</p>
     * @param string $UserAlias <p>用户别名</p>
     * @param string $AccountType <p>账号类型</p>
     * @param integer $PolicySetLength <p>policy集合长度</p><p>单位：个</p><p>默认值：1</p>
     * @param integer $WorkGroupSetLength <p>workgroup集合长度</p><p>单位：个</p><p>默认值：1</p>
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
        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }

        if (array_key_exists("UserDescription",$param) and $param["UserDescription"] !== null) {
            $this->UserDescription = $param["UserDescription"];
        }

        if (array_key_exists("PolicySet",$param) and $param["PolicySet"] !== null) {
            $this->PolicySet = [];
            foreach ($param["PolicySet"] as $key => $value){
                $obj = new Policy();
                $obj->deserialize($value);
                array_push($this->PolicySet, $obj);
            }
        }

        if (array_key_exists("Creator",$param) and $param["Creator"] !== null) {
            $this->Creator = $param["Creator"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("WorkGroupSet",$param) and $param["WorkGroupSet"] !== null) {
            $this->WorkGroupSet = [];
            foreach ($param["WorkGroupSet"] as $key => $value){
                $obj = new WorkGroupMessage();
                $obj->deserialize($value);
                array_push($this->WorkGroupSet, $obj);
            }
        }

        if (array_key_exists("IsOwner",$param) and $param["IsOwner"] !== null) {
            $this->IsOwner = $param["IsOwner"];
        }

        if (array_key_exists("UserType",$param) and $param["UserType"] !== null) {
            $this->UserType = $param["UserType"];
        }

        if (array_key_exists("UserAlias",$param) and $param["UserAlias"] !== null) {
            $this->UserAlias = $param["UserAlias"];
        }

        if (array_key_exists("AccountType",$param) and $param["AccountType"] !== null) {
            $this->AccountType = $param["AccountType"];
        }

        if (array_key_exists("PolicySetLength",$param) and $param["PolicySetLength"] !== null) {
            $this->PolicySetLength = $param["PolicySetLength"];
        }

        if (array_key_exists("WorkGroupSetLength",$param) and $param["WorkGroupSetLength"] !== null) {
            $this->WorkGroupSetLength = $param["WorkGroupSetLength"];
        }
    }
}
