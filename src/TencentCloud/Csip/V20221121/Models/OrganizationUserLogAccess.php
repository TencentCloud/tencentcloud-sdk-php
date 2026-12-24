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
 * 集团成员日志存储情况
 *
 * @method integer getAppId() 获取<p>账号AppId</p>
 * @method void setAppId(integer $AppId) 设置<p>账号AppId</p>
 * @method string getUin() 获取<p>账号Uin信息</p>
 * @method void setUin(string $Uin) 设置<p>账号Uin信息</p>
 * @method string getNickName() 获取<p>昵称</p>
 * @method void setNickName(string $NickName) 设置<p>昵称</p>
 * @method string getNodeName() 获取<p>所属部门</p>
 * @method void setNodeName(string $NodeName) 设置<p>所属部门</p>
 * @method string getJoinType() 获取<p>加入方式</p>
 * @method void setJoinType(string $JoinType) 设置<p>加入方式</p>
 * @method array getProductList() 获取<p>开启的产品列表</p>
 * @method void setProductList(array $ProductList) 设置<p>开启的产品列表</p>
 * @method integer getCloudType() 获取<p>云账号类型</p>
 * @method void setCloudType(integer $CloudType) 设置<p>云账号类型</p>
 * @method string getMemberId() 获取<p>成员Id</p>
 * @method void setMemberId(string $MemberId) 设置<p>成员Id</p>
 * @method integer getIsShared() 获取<p>是否共享: 1共享，2非共享</p>
 * @method void setIsShared(integer $IsShared) 设置<p>是否共享: 1共享，2非共享</p>
 * @method integer getIsSelfBuy() 获取<p>是否自购: 1自购 2非自购</p>
 * @method void setIsSelfBuy(integer $IsSelfBuy) 设置<p>是否自购: 1自购 2非自购</p>
 * @method string getVersion() 获取<p>当前写入的日志格式版本。无版本记录为 V1</p>枚举值：V1：老版V2：新版
 * @method void setVersion(string $Version) 设置<p>当前写入的日志格式版本。无版本记录为 V1</p>枚举值：V1：老版V2：新版
 * @method string getMigrationPhase() 获取<p>升级阶段。为空表示未在升级，升级中版本仍是当前写入版本</p>枚举值：空：未在升级PREPARING：创建新版资源HANDOVER：切换中
 * @method void setMigrationPhase(string $MigrationPhase) 设置<p>升级阶段。为空表示未在升级，升级中版本仍是当前写入版本</p>枚举值：空：未在升级PREPARING：创建新版资源HANDOVER：切换中
 */
class OrganizationUserLogAccess extends AbstractModel
{
    /**
     * @var integer <p>账号AppId</p>
     */
    public $AppId;

    /**
     * @var string <p>账号Uin信息</p>
     */
    public $Uin;

    /**
     * @var string <p>昵称</p>
     */
    public $NickName;

    /**
     * @var string <p>所属部门</p>
     */
    public $NodeName;

    /**
     * @var string <p>加入方式</p>
     */
    public $JoinType;

    /**
     * @var array <p>开启的产品列表</p>
     */
    public $ProductList;

    /**
     * @var integer <p>云账号类型</p>
     */
    public $CloudType;

    /**
     * @var string <p>成员Id</p>
     */
    public $MemberId;

    /**
     * @var integer <p>是否共享: 1共享，2非共享</p>
     */
    public $IsShared;

    /**
     * @var integer <p>是否自购: 1自购 2非自购</p>
     */
    public $IsSelfBuy;

    /**
     * @var string <p>当前写入的日志格式版本。无版本记录为 V1</p>枚举值：V1：老版V2：新版
     */
    public $Version;

    /**
     * @var string <p>升级阶段。为空表示未在升级，升级中版本仍是当前写入版本</p>枚举值：空：未在升级PREPARING：创建新版资源HANDOVER：切换中
     */
    public $MigrationPhase;

    /**
     * @param integer $AppId <p>账号AppId</p>
     * @param string $Uin <p>账号Uin信息</p>
     * @param string $NickName <p>昵称</p>
     * @param string $NodeName <p>所属部门</p>
     * @param string $JoinType <p>加入方式</p>
     * @param array $ProductList <p>开启的产品列表</p>
     * @param integer $CloudType <p>云账号类型</p>
     * @param string $MemberId <p>成员Id</p>
     * @param integer $IsShared <p>是否共享: 1共享，2非共享</p>
     * @param integer $IsSelfBuy <p>是否自购: 1自购 2非自购</p>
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

        if (array_key_exists("NodeName",$param) and $param["NodeName"] !== null) {
            $this->NodeName = $param["NodeName"];
        }

        if (array_key_exists("JoinType",$param) and $param["JoinType"] !== null) {
            $this->JoinType = $param["JoinType"];
        }

        if (array_key_exists("ProductList",$param) and $param["ProductList"] !== null) {
            $this->ProductList = $param["ProductList"];
        }

        if (array_key_exists("CloudType",$param) and $param["CloudType"] !== null) {
            $this->CloudType = $param["CloudType"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("IsShared",$param) and $param["IsShared"] !== null) {
            $this->IsShared = $param["IsShared"];
        }

        if (array_key_exists("IsSelfBuy",$param) and $param["IsSelfBuy"] !== null) {
            $this->IsSelfBuy = $param["IsSelfBuy"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("MigrationPhase",$param) and $param["MigrationPhase"] !== null) {
            $this->MigrationPhase = $param["MigrationPhase"];
        }
    }
}
