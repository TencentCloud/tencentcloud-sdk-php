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
 * 可选订单账号信息
 *
 * @method integer getAppID() 获取账号 AppID。
 * @method void setAppID(integer $AppID) 设置账号 AppID。
 * @method string getUin() 获取账号 UIN。
 * @method void setUin(string $Uin) 设置账号 UIN。
 * @method string getNickName() 获取账号昵称。多云账号优先返回账号自填的标识名。
 * @method void setNickName(string $NickName) 设置账号昵称。多云账号优先返回账号自填的标识名。
 * @method integer getCloudType() 获取账号所属云类型
枚举值：
0：腾讯云
1：亚马逊云
2：微软云
3：谷歌云
4：阿里云
5：华为云
 * @method void setCloudType(integer $CloudType) 设置账号所属云类型
枚举值：
0：腾讯云
1：亚马逊云
2：微软云
3：谷歌云
4：阿里云
5：华为云
 * @method boolean getManageAllMembers() 获取该账号是否可管理全部集团成员。true 表示可管理全部成员；false 表示仅管理部分成员的委派管理员，不能作为订单账号保存。
 * @method void setManageAllMembers(boolean $ManageAllMembers) 设置该账号是否可管理全部集团成员。true 表示可管理全部成员；false 表示仅管理部分成员的委派管理员，不能作为订单账号保存。
 */
class AutoShareOwnerAccount extends AbstractModel
{
    /**
     * @var integer 账号 AppID。
     */
    public $AppID;

    /**
     * @var string 账号 UIN。
     */
    public $Uin;

    /**
     * @var string 账号昵称。多云账号优先返回账号自填的标识名。
     */
    public $NickName;

    /**
     * @var integer 账号所属云类型
枚举值：
0：腾讯云
1：亚马逊云
2：微软云
3：谷歌云
4：阿里云
5：华为云
     */
    public $CloudType;

    /**
     * @var boolean 该账号是否可管理全部集团成员。true 表示可管理全部成员；false 表示仅管理部分成员的委派管理员，不能作为订单账号保存。
     */
    public $ManageAllMembers;

    /**
     * @param integer $AppID 账号 AppID。
     * @param string $Uin 账号 UIN。
     * @param string $NickName 账号昵称。多云账号优先返回账号自填的标识名。
     * @param integer $CloudType 账号所属云类型
枚举值：
0：腾讯云
1：亚马逊云
2：微软云
3：谷歌云
4：阿里云
5：华为云
     * @param boolean $ManageAllMembers 该账号是否可管理全部集团成员。true 表示可管理全部成员；false 表示仅管理部分成员的委派管理员，不能作为订单账号保存。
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

        if (array_key_exists("CloudType",$param) and $param["CloudType"] !== null) {
            $this->CloudType = $param["CloudType"];
        }

        if (array_key_exists("ManageAllMembers",$param) and $param["ManageAllMembers"] !== null) {
            $this->ManageAllMembers = $param["ManageAllMembers"];
        }
    }
}
