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
 * 可同步日志接入配置的一个管辖账号
 *
 * @method integer getAppId() 获取<p>账号 AppId</p>
 * @method void setAppId(integer $AppId) 设置<p>账号 AppId</p>
 * @method string getUin() 获取<p>账号 UIN</p>
 * @method void setUin(string $Uin) 设置<p>账号 UIN</p>
 * @method string getNickName() 获取<p>账号昵称</p>
 * @method void setNickName(string $NickName) 设置<p>账号昵称</p>
 * @method string getMemberId() 获取<p>账号所属集团成员 ID</p>
 * @method void setMemberId(string $MemberId) 设置<p>账号所属集团成员 ID</p>
 * @method integer getIsConfig() 获取<p>是否已配置日志接入。任一产品已配置即为已配置</p>枚举值：0：未配置1：已配置
 * @method void setIsConfig(integer $IsConfig) 设置<p>是否已配置日志接入。任一产品已配置即为已配置</p>枚举值：0：未配置1：已配置
 * @method integer getExistCreating() 获取<p>是否存在创建中的主题。存储天数变更不算创建中</p>枚举值：0：不存在1：存在
 * @method void setExistCreating(integer $ExistCreating) 设置<p>是否存在创建中的主题。存储天数变更不算创建中</p>枚举值：0：不存在1：存在
 * @method array getProductAccessStatus() 获取<p>按产品给出的接入配置状态。产品范围是本次结果中出现过的产品</p>
 * @method void setProductAccessStatus(array $ProductAccessStatus) 设置<p>按产品给出的接入配置状态。产品范围是本次结果中出现过的产品</p>
 * @method boolean getIsSameRegion() 获取<p>地域是否与当前账号一致。当前固定返回 true</p>
 * @method void setIsSameRegion(boolean $IsSameRegion) 设置<p>地域是否与当前账号一致。当前固定返回 true</p>
 * @method string getVersion() 获取<p>当前写入的日志格式版本。无版本记录为 V1</p>枚举值：V1：老版V2：新版
 * @method void setVersion(string $Version) 设置<p>当前写入的日志格式版本。无版本记录为 V1</p>枚举值：V1：老版V2：新版
 * @method string getMigrationPhase() 获取<p>升级阶段。为空表示未在升级，升级中版本仍是当前写入版本</p>枚举值：空：未在升级PREPARING：创建新版资源HANDOVER：切换中
 * @method void setMigrationPhase(string $MigrationPhase) 设置<p>升级阶段。为空表示未在升级，升级中版本仍是当前写入版本</p>枚举值：空：未在升级PREPARING：创建新版资源HANDOVER：切换中
 */
class SyncAccessConfig extends AbstractModel
{
    /**
     * @var integer <p>账号 AppId</p>
     */
    public $AppId;

    /**
     * @var string <p>账号 UIN</p>
     */
    public $Uin;

    /**
     * @var string <p>账号昵称</p>
     */
    public $NickName;

    /**
     * @var string <p>账号所属集团成员 ID</p>
     */
    public $MemberId;

    /**
     * @var integer <p>是否已配置日志接入。任一产品已配置即为已配置</p>枚举值：0：未配置1：已配置
     */
    public $IsConfig;

    /**
     * @var integer <p>是否存在创建中的主题。存储天数变更不算创建中</p>枚举值：0：不存在1：存在
     */
    public $ExistCreating;

    /**
     * @var array <p>按产品给出的接入配置状态。产品范围是本次结果中出现过的产品</p>
     */
    public $ProductAccessStatus;

    /**
     * @var boolean <p>地域是否与当前账号一致。当前固定返回 true</p>
     */
    public $IsSameRegion;

    /**
     * @var string <p>当前写入的日志格式版本。无版本记录为 V1</p>枚举值：V1：老版V2：新版
     */
    public $Version;

    /**
     * @var string <p>升级阶段。为空表示未在升级，升级中版本仍是当前写入版本</p>枚举值：空：未在升级PREPARING：创建新版资源HANDOVER：切换中
     */
    public $MigrationPhase;

    /**
     * @param integer $AppId <p>账号 AppId</p>
     * @param string $Uin <p>账号 UIN</p>
     * @param string $NickName <p>账号昵称</p>
     * @param string $MemberId <p>账号所属集团成员 ID</p>
     * @param integer $IsConfig <p>是否已配置日志接入。任一产品已配置即为已配置</p>枚举值：0：未配置1：已配置
     * @param integer $ExistCreating <p>是否存在创建中的主题。存储天数变更不算创建中</p>枚举值：0：不存在1：存在
     * @param array $ProductAccessStatus <p>按产品给出的接入配置状态。产品范围是本次结果中出现过的产品</p>
     * @param boolean $IsSameRegion <p>地域是否与当前账号一致。当前固定返回 true</p>
     * @param string $Version <p>当前写入的日志格式版本。无版本记录为 V1</p>枚举值：V1：老版V2：新版
     * @param string $MigrationPhase <p>升级阶段。为空表示未在升级，升级中版本仍是当前写入版本</p>枚举值：空：未在升级PREPARING：创建新版资源HANDOVER：切换中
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
        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("NickName",$param) and $param["NickName"] !== null) {
            $this->NickName = $param["NickName"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("IsConfig",$param) and $param["IsConfig"] !== null) {
            $this->IsConfig = $param["IsConfig"];
        }

        if (array_key_exists("ExistCreating",$param) and $param["ExistCreating"] !== null) {
            $this->ExistCreating = $param["ExistCreating"];
        }

        if (array_key_exists("ProductAccessStatus",$param) and $param["ProductAccessStatus"] !== null) {
            $this->ProductAccessStatus = [];
            foreach ($param["ProductAccessStatus"] as $key => $value){
                $obj = new ProductAccessStatus();
                $obj->deserialize($value);
                array_push($this->ProductAccessStatus, $obj);
            }
        }

        if (array_key_exists("IsSameRegion",$param) and $param["IsSameRegion"] !== null) {
            $this->IsSameRegion = $param["IsSameRegion"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("MigrationPhase",$param) and $param["MigrationPhase"] !== null) {
            $this->MigrationPhase = $param["MigrationPhase"];
        }
    }
}
