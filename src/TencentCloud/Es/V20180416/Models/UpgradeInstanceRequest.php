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
namespace TencentCloud\Es\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UpgradeInstance请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method string getEsVersion() 获取<p>目标ES版本，支持：”6.4.3“, &quot;6.8.2&quot;，&quot;7.5.1&quot;, &quot;7.10.1&quot;, &quot;7.14.2&quot;</p>
 * @method void setEsVersion(string $EsVersion) 设置<p>目标ES版本，支持：”6.4.3“, &quot;6.8.2&quot;，&quot;7.5.1&quot;, &quot;7.10.1&quot;, &quot;7.14.2&quot;</p>
 * @method boolean getCheckOnly() 获取<p>是否只做升级检查，默认值为false</p>
 * @method void setCheckOnly(boolean $CheckOnly) 设置<p>是否只做升级检查，默认值为false</p>
 * @method string getLicenseType() 获取<p>目标商业特性版本：<li>oss 开源版</li><li>basic 基础版</li>当前仅在5.6.4升级6.x版本时使用，默认值为basic</p>
 * @method void setLicenseType(string $LicenseType) 设置<p>目标商业特性版本：<li>oss 开源版</li><li>basic 基础版</li>当前仅在5.6.4升级6.x版本时使用，默认值为basic</p>
 * @method integer getBasicSecurityType() 获取<p>6.8（及以上版本）基础版是否开启xpack security认证<li>1：不开启</li><li>2：开启</li></p>
 * @method void setBasicSecurityType(integer $BasicSecurityType) 设置<p>6.8（及以上版本）基础版是否开启xpack security认证<li>1：不开启</li><li>2：开启</li></p>
 * @method string getUpgradeMode() 获取<p>升级方式：<li>scale 蓝绿变更</li><li>restart 滚动重启</li>默认值为scale</p>
 * @method void setUpgradeMode(string $UpgradeMode) 设置<p>升级方式：<li>scale 蓝绿变更</li><li>restart 滚动重启</li>默认值为scale</p>
 * @method boolean getCosBackup() 获取<p>升级版本前是否对集群进行备份，默认不备份</p>
 * @method void setCosBackup(boolean $CosBackup) 设置<p>升级版本前是否对集群进行备份，默认不备份</p>
 * @method boolean getSkipCheckForceRestart() 获取<p>滚动模式时，是否跳过检查，进行强制重启。默认值为false</p>
 * @method void setSkipCheckForceRestart(boolean $SkipCheckForceRestart) 设置<p>滚动模式时，是否跳过检查，进行强制重启。默认值为false</p>
 * @method integer getCvmDelayOnlineTime() 获取<p>cvm延迟上架参数</p>
 * @method void setCvmDelayOnlineTime(integer $CvmDelayOnlineTime) 设置<p>cvm延迟上架参数</p>
 * @method integer getShardAllocationConcurrents() 获取<p>分片迁移并发数</p>
 * @method void setShardAllocationConcurrents(integer $ShardAllocationConcurrents) 设置<p>分片迁移并发数</p>
 * @method integer getShardAllocationBytes() 获取<p>分片迁移并发速度</p>
 * @method void setShardAllocationBytes(integer $ShardAllocationBytes) 设置<p>分片迁移并发速度</p>
 * @method boolean getEnableScheduleRecoverGroup() 获取<p>是否开启置放群组异步任务</p>
 * @method void setEnableScheduleRecoverGroup(boolean $EnableScheduleRecoverGroup) 设置<p>是否开启置放群组异步任务</p>
 * @method EnableScheduleOperationDuration getEnableScheduleOperationDuration() 获取<p>置放群组异步任务时间段</p>
 * @method void setEnableScheduleOperationDuration(EnableScheduleOperationDuration $EnableScheduleOperationDuration) 设置<p>置放群组异步任务时间段</p>
 * @method boolean getEnableGrayUpgrade() 获取<p>是否启用灰度升级功能</p>
 * @method void setEnableGrayUpgrade(boolean $EnableGrayUpgrade) 设置<p>是否启用灰度升级功能</p>
 * @method boolean getAcceptUnhealthyRisk() 获取<p>是否接受灰度流程导致集群不健康风险，如yellow状态</p>
 * @method void setAcceptUnhealthyRisk(boolean $AcceptUnhealthyRisk) 设置<p>是否接受灰度流程导致集群不健康风险，如yellow状态</p>
 */
class UpgradeInstanceRequest extends AbstractModel
{
    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var string <p>目标ES版本，支持：”6.4.3“, &quot;6.8.2&quot;，&quot;7.5.1&quot;, &quot;7.10.1&quot;, &quot;7.14.2&quot;</p>
     */
    public $EsVersion;

    /**
     * @var boolean <p>是否只做升级检查，默认值为false</p>
     */
    public $CheckOnly;

    /**
     * @var string <p>目标商业特性版本：<li>oss 开源版</li><li>basic 基础版</li>当前仅在5.6.4升级6.x版本时使用，默认值为basic</p>
     */
    public $LicenseType;

    /**
     * @var integer <p>6.8（及以上版本）基础版是否开启xpack security认证<li>1：不开启</li><li>2：开启</li></p>
     */
    public $BasicSecurityType;

    /**
     * @var string <p>升级方式：<li>scale 蓝绿变更</li><li>restart 滚动重启</li>默认值为scale</p>
     */
    public $UpgradeMode;

    /**
     * @var boolean <p>升级版本前是否对集群进行备份，默认不备份</p>
     */
    public $CosBackup;

    /**
     * @var boolean <p>滚动模式时，是否跳过检查，进行强制重启。默认值为false</p>
     */
    public $SkipCheckForceRestart;

    /**
     * @var integer <p>cvm延迟上架参数</p>
     */
    public $CvmDelayOnlineTime;

    /**
     * @var integer <p>分片迁移并发数</p>
     */
    public $ShardAllocationConcurrents;

    /**
     * @var integer <p>分片迁移并发速度</p>
     */
    public $ShardAllocationBytes;

    /**
     * @var boolean <p>是否开启置放群组异步任务</p>
     */
    public $EnableScheduleRecoverGroup;

    /**
     * @var EnableScheduleOperationDuration <p>置放群组异步任务时间段</p>
     */
    public $EnableScheduleOperationDuration;

    /**
     * @var boolean <p>是否启用灰度升级功能</p>
     */
    public $EnableGrayUpgrade;

    /**
     * @var boolean <p>是否接受灰度流程导致集群不健康风险，如yellow状态</p>
     */
    public $AcceptUnhealthyRisk;

    /**
     * @param string $InstanceId <p>实例ID</p>
     * @param string $EsVersion <p>目标ES版本，支持：”6.4.3“, &quot;6.8.2&quot;，&quot;7.5.1&quot;, &quot;7.10.1&quot;, &quot;7.14.2&quot;</p>
     * @param boolean $CheckOnly <p>是否只做升级检查，默认值为false</p>
     * @param string $LicenseType <p>目标商业特性版本：<li>oss 开源版</li><li>basic 基础版</li>当前仅在5.6.4升级6.x版本时使用，默认值为basic</p>
     * @param integer $BasicSecurityType <p>6.8（及以上版本）基础版是否开启xpack security认证<li>1：不开启</li><li>2：开启</li></p>
     * @param string $UpgradeMode <p>升级方式：<li>scale 蓝绿变更</li><li>restart 滚动重启</li>默认值为scale</p>
     * @param boolean $CosBackup <p>升级版本前是否对集群进行备份，默认不备份</p>
     * @param boolean $SkipCheckForceRestart <p>滚动模式时，是否跳过检查，进行强制重启。默认值为false</p>
     * @param integer $CvmDelayOnlineTime <p>cvm延迟上架参数</p>
     * @param integer $ShardAllocationConcurrents <p>分片迁移并发数</p>
     * @param integer $ShardAllocationBytes <p>分片迁移并发速度</p>
     * @param boolean $EnableScheduleRecoverGroup <p>是否开启置放群组异步任务</p>
     * @param EnableScheduleOperationDuration $EnableScheduleOperationDuration <p>置放群组异步任务时间段</p>
     * @param boolean $EnableGrayUpgrade <p>是否启用灰度升级功能</p>
     * @param boolean $AcceptUnhealthyRisk <p>是否接受灰度流程导致集群不健康风险，如yellow状态</p>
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

        if (array_key_exists("EsVersion",$param) and $param["EsVersion"] !== null) {
            $this->EsVersion = $param["EsVersion"];
        }

        if (array_key_exists("CheckOnly",$param) and $param["CheckOnly"] !== null) {
            $this->CheckOnly = $param["CheckOnly"];
        }

        if (array_key_exists("LicenseType",$param) and $param["LicenseType"] !== null) {
            $this->LicenseType = $param["LicenseType"];
        }

        if (array_key_exists("BasicSecurityType",$param) and $param["BasicSecurityType"] !== null) {
            $this->BasicSecurityType = $param["BasicSecurityType"];
        }

        if (array_key_exists("UpgradeMode",$param) and $param["UpgradeMode"] !== null) {
            $this->UpgradeMode = $param["UpgradeMode"];
        }

        if (array_key_exists("CosBackup",$param) and $param["CosBackup"] !== null) {
            $this->CosBackup = $param["CosBackup"];
        }

        if (array_key_exists("SkipCheckForceRestart",$param) and $param["SkipCheckForceRestart"] !== null) {
            $this->SkipCheckForceRestart = $param["SkipCheckForceRestart"];
        }

        if (array_key_exists("CvmDelayOnlineTime",$param) and $param["CvmDelayOnlineTime"] !== null) {
            $this->CvmDelayOnlineTime = $param["CvmDelayOnlineTime"];
        }

        if (array_key_exists("ShardAllocationConcurrents",$param) and $param["ShardAllocationConcurrents"] !== null) {
            $this->ShardAllocationConcurrents = $param["ShardAllocationConcurrents"];
        }

        if (array_key_exists("ShardAllocationBytes",$param) and $param["ShardAllocationBytes"] !== null) {
            $this->ShardAllocationBytes = $param["ShardAllocationBytes"];
        }

        if (array_key_exists("EnableScheduleRecoverGroup",$param) and $param["EnableScheduleRecoverGroup"] !== null) {
            $this->EnableScheduleRecoverGroup = $param["EnableScheduleRecoverGroup"];
        }

        if (array_key_exists("EnableScheduleOperationDuration",$param) and $param["EnableScheduleOperationDuration"] !== null) {
            $this->EnableScheduleOperationDuration = new EnableScheduleOperationDuration();
            $this->EnableScheduleOperationDuration->deserialize($param["EnableScheduleOperationDuration"]);
        }

        if (array_key_exists("EnableGrayUpgrade",$param) and $param["EnableGrayUpgrade"] !== null) {
            $this->EnableGrayUpgrade = $param["EnableGrayUpgrade"];
        }

        if (array_key_exists("AcceptUnhealthyRisk",$param) and $param["AcceptUnhealthyRisk"] !== null) {
            $this->AcceptUnhealthyRisk = $param["AcceptUnhealthyRisk"];
        }
    }
}
