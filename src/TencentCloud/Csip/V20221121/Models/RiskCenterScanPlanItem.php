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
 * 风险中心周期计划
 *
 * @method integer getID() 获取扫描计划ID
 * @method void setID(integer $ID) 设置扫描计划ID
 * @method integer getCreateAppID() 获取计划创建者appid
 * @method void setCreateAppID(integer $CreateAppID) 设置计划创建者appid
 * @method string getScanPlanName() 获取扫描计划名称
 * @method void setScanPlanName(string $ScanPlanName) 设置扫描计划名称
 * @method string getScanPlanContent() 获取扫描计划表达式
 * @method void setScanPlanContent(string $ScanPlanContent) 设置扫描计划表达式
 * @method integer getScanModule() 获取 扫描模块(1:网络扫描;2:agentless扫描)
 * @method void setScanModule(integer $ScanModule) 设置 扫描模块(1:网络扫描;2:agentless扫描)
 * @method string getScanItem() 获取扫描项目
 * @method void setScanItem(string $ScanItem) 设置扫描项目
 * @method integer getScanAssetType() 获取扫描资产类型(0:全部资产;1:剔除资产;2:自选资产;3:核心资产)
 * @method void setScanAssetType(integer $ScanAssetType) 设置扫描资产类型(0:全部资产;1:剔除资产;2:自选资产;3:核心资产)
 * @method integer getTargetAppIDCount() 获取扫描指定账号数量
 * @method void setTargetAppIDCount(integer $TargetAppIDCount) 设置扫描指定账号数量
 * @method integer getAssetCount() 获取扫描资产数量
 * @method void setAssetCount(integer $AssetCount) 设置扫描资产数量
 * @method integer getExcludeAssetCount() 获取剔除资产数量
 * @method void setExcludeAssetCount(integer $ExcludeAssetCount) 设置剔除资产数量
 * @method string getScanPlanStatus() 获取扫描计划开启状态
 * @method void setScanPlanStatus(string $ScanPlanStatus) 设置扫描计划开启状态
 * @method integer getTaskCount() 获取计划已执行任务数量
 * @method void setTaskCount(integer $TaskCount) 设置计划已执行任务数量
 * @method string getScanPlanTimezone() 获取时区
 * @method void setScanPlanTimezone(string $ScanPlanTimezone) 设置时区
 */
class RiskCenterScanPlanItem extends AbstractModel
{
    /**
     * @var integer 扫描计划ID
     */
    public $ID;

    /**
     * @var integer 计划创建者appid
     */
    public $CreateAppID;

    /**
     * @var string 扫描计划名称
     */
    public $ScanPlanName;

    /**
     * @var string 扫描计划表达式
     */
    public $ScanPlanContent;

    /**
     * @var integer  扫描模块(1:网络扫描;2:agentless扫描)
     */
    public $ScanModule;

    /**
     * @var string 扫描项目
     */
    public $ScanItem;

    /**
     * @var integer 扫描资产类型(0:全部资产;1:剔除资产;2:自选资产;3:核心资产)
     */
    public $ScanAssetType;

    /**
     * @var integer 扫描指定账号数量
     */
    public $TargetAppIDCount;

    /**
     * @var integer 扫描资产数量
     */
    public $AssetCount;

    /**
     * @var integer 剔除资产数量
     */
    public $ExcludeAssetCount;

    /**
     * @var string 扫描计划开启状态
     */
    public $ScanPlanStatus;

    /**
     * @var integer 计划已执行任务数量
     */
    public $TaskCount;

    /**
     * @var string 时区
     */
    public $ScanPlanTimezone;

    /**
     * @param integer $ID 扫描计划ID
     * @param integer $CreateAppID 计划创建者appid
     * @param string $ScanPlanName 扫描计划名称
     * @param string $ScanPlanContent 扫描计划表达式
     * @param integer $ScanModule  扫描模块(1:网络扫描;2:agentless扫描)
     * @param string $ScanItem 扫描项目
     * @param integer $ScanAssetType 扫描资产类型(0:全部资产;1:剔除资产;2:自选资产;3:核心资产)
     * @param integer $TargetAppIDCount 扫描指定账号数量
     * @param integer $AssetCount 扫描资产数量
     * @param integer $ExcludeAssetCount 剔除资产数量
     * @param string $ScanPlanStatus 扫描计划开启状态
     * @param integer $TaskCount 计划已执行任务数量
     * @param string $ScanPlanTimezone 时区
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
        if (array_key_exists("ID",$param) and $param["ID"] !== null) {
            $this->ID = $param["ID"];
        }

        if (array_key_exists("CreateAppID",$param) and $param["CreateAppID"] !== null) {
            $this->CreateAppID = $param["CreateAppID"];
        }

        if (array_key_exists("ScanPlanName",$param) and $param["ScanPlanName"] !== null) {
            $this->ScanPlanName = $param["ScanPlanName"];
        }

        if (array_key_exists("ScanPlanContent",$param) and $param["ScanPlanContent"] !== null) {
            $this->ScanPlanContent = $param["ScanPlanContent"];
        }

        if (array_key_exists("ScanModule",$param) and $param["ScanModule"] !== null) {
            $this->ScanModule = $param["ScanModule"];
        }

        if (array_key_exists("ScanItem",$param) and $param["ScanItem"] !== null) {
            $this->ScanItem = $param["ScanItem"];
        }

        if (array_key_exists("ScanAssetType",$param) and $param["ScanAssetType"] !== null) {
            $this->ScanAssetType = $param["ScanAssetType"];
        }

        if (array_key_exists("TargetAppIDCount",$param) and $param["TargetAppIDCount"] !== null) {
            $this->TargetAppIDCount = $param["TargetAppIDCount"];
        }

        if (array_key_exists("AssetCount",$param) and $param["AssetCount"] !== null) {
            $this->AssetCount = $param["AssetCount"];
        }

        if (array_key_exists("ExcludeAssetCount",$param) and $param["ExcludeAssetCount"] !== null) {
            $this->ExcludeAssetCount = $param["ExcludeAssetCount"];
        }

        if (array_key_exists("ScanPlanStatus",$param) and $param["ScanPlanStatus"] !== null) {
            $this->ScanPlanStatus = $param["ScanPlanStatus"];
        }

        if (array_key_exists("TaskCount",$param) and $param["TaskCount"] !== null) {
            $this->TaskCount = $param["TaskCount"];
        }

        if (array_key_exists("ScanPlanTimezone",$param) and $param["ScanPlanTimezone"] !== null) {
            $this->ScanPlanTimezone = $param["ScanPlanTimezone"];
        }
    }
}
