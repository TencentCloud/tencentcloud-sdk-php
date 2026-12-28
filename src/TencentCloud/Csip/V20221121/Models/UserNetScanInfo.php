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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 账号的网络风险扫描配额信息
 *
 * @method integer getAppID() 获取账号 AppID。
 * @method void setAppID(integer $AppID) 设置账号 AppID。
 * @method string getUin() 获取账号 UIN。账号不在集团成员中时为空字符串。
 * @method void setUin(string $Uin) 设置账号 UIN。账号不在集团成员中时为空字符串。
 * @method string getNickName() 获取账号昵称。账号不在集团成员中时为空字符串。
 * @method void setNickName(string $NickName) 设置账号昵称。账号不在集团成员中时为空字符串。
 * @method integer getNetScanNum() 获取所属订单的网络风险扫描配额，单位：次。试用订单为试用配额。无配额时为 0。
 * @method void setNetScanNum(integer $NetScanNum) 设置所属订单的网络风险扫描配额，单位：次。试用订单为试用配额。无配额时为 0。
 * @method integer getUsedCount() 获取所属订单在当前计费周期内已使用的配额，单位：次。按计费周期重置，包含共享账号的消耗。无配额时为 0。
 * @method void setUsedCount(integer $UsedCount) 设置所属订单在当前计费周期内已使用的配额，单位：次。按计费周期重置，包含共享账号的消耗。无配额时为 0。
 * @method integer getIsShared() 获取是否被其他账号共享网络风险扫描配额
枚举值：
1：被共享
2：未被共享
账号已自行购买时恒为 2。
 * @method void setIsShared(integer $IsShared) 设置是否被其他账号共享网络风险扫描配额
枚举值：
1：被共享
2：未被共享
账号已自行购买时恒为 2。
 * @method integer getIsSelfBuy() 获取是否自行购买网络风险扫描配额（包含正式、隔离、试用中的订单）
枚举值：
1：自行购买
2：未自行购买
 * @method void setIsSelfBuy(integer $IsSelfBuy) 设置是否自行购买网络风险扫描配额（包含正式、隔离、试用中的订单）
枚举值：
1：自行购买
2：未自行购买
 * @method integer getShareFromAppID() 获取配额所属订单的账号 AppID。自行购买时为账号自身，被共享时为共享来源账号，无配额时为 0。
 * @method void setShareFromAppID(integer $ShareFromAppID) 设置配额所属订单的账号 AppID。自行购买时为账号自身，被共享时为共享来源账号，无配额时为 0。
 * @method string getRole() 获取账号在集团中的角色
枚举值：
admin：管理员
delegatedAdmin：委派管理员
member：普通成员
账号不在集团成员中时为空字符串。
 * @method void setRole(string $Role) 设置账号在集团中的角色
枚举值：
admin：管理员
delegatedAdmin：委派管理员
member：普通成员
账号不在集团成员中时为空字符串。
 * @method string getDepartment() 获取账号所属部门名称。未设置部门时为空字符串。
 * @method void setDepartment(string $Department) 设置账号所属部门名称。未设置部门时为空字符串。
 * @method integer getCloudType() 获取账号所属云类型
枚举值：
0：腾讯云
1：亚马逊云
2：微软云
3：谷歌云
4：阿里云
5：华为云
6：腾讯私有云
 * @method void setCloudType(integer $CloudType) 设置账号所属云类型
枚举值：
0：腾讯云
1：亚马逊云
2：微软云
3：谷歌云
4：阿里云
5：华为云
6：腾讯私有云
 */
class UserNetScanInfo extends AbstractModel
{
    /**
     * @var integer 账号 AppID。
     */
    public $AppID;

    /**
     * @var string 账号 UIN。账号不在集团成员中时为空字符串。
     */
    public $Uin;

    /**
     * @var string 账号昵称。账号不在集团成员中时为空字符串。
     */
    public $NickName;

    /**
     * @var integer 所属订单的网络风险扫描配额，单位：次。试用订单为试用配额。无配额时为 0。
     */
    public $NetScanNum;

    /**
     * @var integer 所属订单在当前计费周期内已使用的配额，单位：次。按计费周期重置，包含共享账号的消耗。无配额时为 0。
     */
    public $UsedCount;

    /**
     * @var integer 是否被其他账号共享网络风险扫描配额
枚举值：
1：被共享
2：未被共享
账号已自行购买时恒为 2。
     */
    public $IsShared;

    /**
     * @var integer 是否自行购买网络风险扫描配额（包含正式、隔离、试用中的订单）
枚举值：
1：自行购买
2：未自行购买
     */
    public $IsSelfBuy;

    /**
     * @var integer 配额所属订单的账号 AppID。自行购买时为账号自身，被共享时为共享来源账号，无配额时为 0。
     */
    public $ShareFromAppID;

    /**
     * @var string 账号在集团中的角色
枚举值：
admin：管理员
delegatedAdmin：委派管理员
member：普通成员
账号不在集团成员中时为空字符串。
     */
    public $Role;

    /**
     * @var string 账号所属部门名称。未设置部门时为空字符串。
     */
    public $Department;

    /**
     * @var integer 账号所属云类型
枚举值：
0：腾讯云
1：亚马逊云
2：微软云
3：谷歌云
4：阿里云
5：华为云
6：腾讯私有云
     */
    public $CloudType;

    /**
     * @param integer $AppID 账号 AppID。
     * @param string $Uin 账号 UIN。账号不在集团成员中时为空字符串。
     * @param string $NickName 账号昵称。账号不在集团成员中时为空字符串。
     * @param integer $NetScanNum 所属订单的网络风险扫描配额，单位：次。试用订单为试用配额。无配额时为 0。
     * @param integer $UsedCount 所属订单在当前计费周期内已使用的配额，单位：次。按计费周期重置，包含共享账号的消耗。无配额时为 0。
     * @param integer $IsShared 是否被其他账号共享网络风险扫描配额
枚举值：
1：被共享
2：未被共享
账号已自行购买时恒为 2。
     * @param integer $IsSelfBuy 是否自行购买网络风险扫描配额（包含正式、隔离、试用中的订单）
枚举值：
1：自行购买
2：未自行购买
     * @param integer $ShareFromAppID 配额所属订单的账号 AppID。自行购买时为账号自身，被共享时为共享来源账号，无配额时为 0。
     * @param string $Role 账号在集团中的角色
枚举值：
admin：管理员
delegatedAdmin：委派管理员
member：普通成员
账号不在集团成员中时为空字符串。
     * @param string $Department 账号所属部门名称。未设置部门时为空字符串。
     * @param integer $CloudType 账号所属云类型
枚举值：
0：腾讯云
1：亚马逊云
2：微软云
3：谷歌云
4：阿里云
5：华为云
6：腾讯私有云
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
        if (array_key_exists("AppID",$param) and $param["AppID"] !== null) {
            $this->AppID = $param["AppID"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("NickName",$param) and $param["NickName"] !== null) {
            $this->NickName = $param["NickName"];
        }

        if (array_key_exists("NetScanNum",$param) and $param["NetScanNum"] !== null) {
            $this->NetScanNum = $param["NetScanNum"];
        }

        if (array_key_exists("UsedCount",$param) and $param["UsedCount"] !== null) {
            $this->UsedCount = $param["UsedCount"];
        }

        if (array_key_exists("IsShared",$param) and $param["IsShared"] !== null) {
            $this->IsShared = $param["IsShared"];
        }

        if (array_key_exists("IsSelfBuy",$param) and $param["IsSelfBuy"] !== null) {
            $this->IsSelfBuy = $param["IsSelfBuy"];
        }

        if (array_key_exists("ShareFromAppID",$param) and $param["ShareFromAppID"] !== null) {
            $this->ShareFromAppID = $param["ShareFromAppID"];
        }

        if (array_key_exists("Role",$param) and $param["Role"] !== null) {
            $this->Role = $param["Role"];
        }

        if (array_key_exists("Department",$param) and $param["Department"] !== null) {
            $this->Department = $param["Department"];
        }

        if (array_key_exists("CloudType",$param) and $param["CloudType"] !== null) {
            $this->CloudType = $param["CloudType"];
        }
    }
}
