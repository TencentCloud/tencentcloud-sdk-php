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
namespace TencentCloud\Sqlserver\V20180328\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeDBInstancesAttribute返回参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method string getRegularBackupEnable() 获取<p>定期备份状态 enable-开启，disable-关闭</p>
 * @method void setRegularBackupEnable(string $RegularBackupEnable) 设置<p>定期备份状态 enable-开启，disable-关闭</p>
 * @method integer getRegularBackupSaveDays() 获取<p>定期备份保留天数 [90 - 3650]天</p>
 * @method void setRegularBackupSaveDays(integer $RegularBackupSaveDays) 设置<p>定期备份保留天数 [90 - 3650]天</p>
 * @method string getRegularBackupStrategy() 获取<p>定期备份策略 years-每年，quarters-每季度，months-每月</p>
 * @method void setRegularBackupStrategy(string $RegularBackupStrategy) 设置<p>定期备份策略 years-每年，quarters-每季度，months-每月</p>
 * @method integer getRegularBackupCounts() 获取<p>定期备份保留个数</p>
 * @method void setRegularBackupCounts(integer $RegularBackupCounts) 设置<p>定期备份保留个数</p>
 * @method string getRegularBackupStartTime() 获取<p>定期备份开始日期，格式-YYYY-MM-DD 默认当前日期</p>
 * @method void setRegularBackupStartTime(string $RegularBackupStartTime) 设置<p>定期备份开始日期，格式-YYYY-MM-DD 默认当前日期</p>
 * @method integer getBlockedThreshold() 获取<p>阻塞进程阈值，单位毫秒</p>
 * @method void setBlockedThreshold(integer $BlockedThreshold) 设置<p>阻塞进程阈值，单位毫秒</p>
 * @method integer getEventSaveDays() 获取<p>慢SQL、阻塞、死锁扩展事件文件保留时长</p>
 * @method void setEventSaveDays(integer $EventSaveDays) 设置<p>慢SQL、阻塞、死锁扩展事件文件保留时长</p>
 * @method TDEConfigAttribute getTDEConfig() 获取<p>TDE透明数据加密配置</p>
 * @method void setTDEConfig(TDEConfigAttribute $TDEConfig) 设置<p>TDE透明数据加密配置</p>
 * @method SSLConfig getSSLConfig() 获取<p>SSL加密</p>
 * @method void setSSLConfig(SSLConfig $SSLConfig) 设置<p>SSL加密</p>
 * @method DrReadableInfo getDrReadableInfo() 获取<p>双节点备机只读信息</p>
 * @method void setDrReadableInfo(DrReadableInfo $DrReadableInfo) 设置<p>双节点备机只读信息</p>
 * @method array getOldVipList() 获取<p>等待回收的IP列表</p>
 * @method void setOldVipList(array $OldVipList) 设置<p>等待回收的IP列表</p>
 * @method string getXEventStatus() 获取<p>操作日志采集状态，enable-采集中，disable-不可用，renew_doing-配置开启或关闭中</p>
 * @method void setXEventStatus(string $XEventStatus) 设置<p>操作日志采集状态，enable-采集中，disable-不可用，renew_doing-配置开启或关闭中</p>
 * @method array getMultiDrReadableInfo() 获取<p>多节点备机只读信息</p>
 * @method void setMultiDrReadableInfo(array $MultiDrReadableInfo) 设置<p>多节点备机只读信息</p>
 * @method integer getIsDiskEncryptFlag() 获取<p>是否开启磁盘加密，1-开启，0-未开启</p>
 * @method void setIsDiskEncryptFlag(integer $IsDiskEncryptFlag) 设置<p>是否开启磁盘加密，1-开启，0-未开启</p>
 * @method integer getIsSafetyLimited() 获取<p>是否安全限制部分功能，0-没有限制，1-有限制。限制的功能有：修改可用区、迁移变配、DTS数据迁移等</p>
 * @method void setIsSafetyLimited(integer $IsSafetyLimited) 设置<p>是否安全限制部分功能，0-没有限制，1-有限制。限制的功能有：修改可用区、迁移变配、DTS数据迁移等</p>
 * @method integer getIsSupportSA() 获取<p>是否支持创建SA权限账号，0-不支持，1-支持</p>
 * @method void setIsSupportSA(integer $IsSupportSA) 设置<p>是否支持创建SA权限账号，0-不支持，1-支持</p>
 * @method integer getSlowLogThreshold() 获取<p>慢SQL阈值，单位毫秒</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSlowLogThreshold(integer $SlowLogThreshold) 设置<p>慢SQL阈值，单位毫秒</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getPasswordPolicyStatus() 获取<p>密码复杂度增强状态</p><p>枚举值：</p><ul><li>0： 未开启</li><li>1： 开启中</li><li>2： 已开启</li><li>3： 开启失败</li></ul>
 * @method void setPasswordPolicyStatus(integer $PasswordPolicyStatus) 设置<p>密码复杂度增强状态</p><p>枚举值：</p><ul><li>0： 未开启</li><li>1： 开启中</li><li>2： 已开启</li><li>3： 开启失败</li></ul>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeDBInstancesAttributeResponse extends AbstractModel
{
    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var string <p>定期备份状态 enable-开启，disable-关闭</p>
     */
    public $RegularBackupEnable;

    /**
     * @var integer <p>定期备份保留天数 [90 - 3650]天</p>
     */
    public $RegularBackupSaveDays;

    /**
     * @var string <p>定期备份策略 years-每年，quarters-每季度，months-每月</p>
     */
    public $RegularBackupStrategy;

    /**
     * @var integer <p>定期备份保留个数</p>
     */
    public $RegularBackupCounts;

    /**
     * @var string <p>定期备份开始日期，格式-YYYY-MM-DD 默认当前日期</p>
     */
    public $RegularBackupStartTime;

    /**
     * @var integer <p>阻塞进程阈值，单位毫秒</p>
     */
    public $BlockedThreshold;

    /**
     * @var integer <p>慢SQL、阻塞、死锁扩展事件文件保留时长</p>
     */
    public $EventSaveDays;

    /**
     * @var TDEConfigAttribute <p>TDE透明数据加密配置</p>
     */
    public $TDEConfig;

    /**
     * @var SSLConfig <p>SSL加密</p>
     */
    public $SSLConfig;

    /**
     * @var DrReadableInfo <p>双节点备机只读信息</p>
     */
    public $DrReadableInfo;

    /**
     * @var array <p>等待回收的IP列表</p>
     */
    public $OldVipList;

    /**
     * @var string <p>操作日志采集状态，enable-采集中，disable-不可用，renew_doing-配置开启或关闭中</p>
     */
    public $XEventStatus;

    /**
     * @var array <p>多节点备机只读信息</p>
     */
    public $MultiDrReadableInfo;

    /**
     * @var integer <p>是否开启磁盘加密，1-开启，0-未开启</p>
     */
    public $IsDiskEncryptFlag;

    /**
     * @var integer <p>是否安全限制部分功能，0-没有限制，1-有限制。限制的功能有：修改可用区、迁移变配、DTS数据迁移等</p>
     */
    public $IsSafetyLimited;

    /**
     * @var integer <p>是否支持创建SA权限账号，0-不支持，1-支持</p>
     */
    public $IsSupportSA;

    /**
     * @var integer <p>慢SQL阈值，单位毫秒</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SlowLogThreshold;

    /**
     * @var integer <p>密码复杂度增强状态</p><p>枚举值：</p><ul><li>0： 未开启</li><li>1： 开启中</li><li>2： 已开启</li><li>3： 开启失败</li></ul>
     */
    public $PasswordPolicyStatus;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $InstanceId <p>实例ID</p>
     * @param string $RegularBackupEnable <p>定期备份状态 enable-开启，disable-关闭</p>
     * @param integer $RegularBackupSaveDays <p>定期备份保留天数 [90 - 3650]天</p>
     * @param string $RegularBackupStrategy <p>定期备份策略 years-每年，quarters-每季度，months-每月</p>
     * @param integer $RegularBackupCounts <p>定期备份保留个数</p>
     * @param string $RegularBackupStartTime <p>定期备份开始日期，格式-YYYY-MM-DD 默认当前日期</p>
     * @param integer $BlockedThreshold <p>阻塞进程阈值，单位毫秒</p>
     * @param integer $EventSaveDays <p>慢SQL、阻塞、死锁扩展事件文件保留时长</p>
     * @param TDEConfigAttribute $TDEConfig <p>TDE透明数据加密配置</p>
     * @param SSLConfig $SSLConfig <p>SSL加密</p>
     * @param DrReadableInfo $DrReadableInfo <p>双节点备机只读信息</p>
     * @param array $OldVipList <p>等待回收的IP列表</p>
     * @param string $XEventStatus <p>操作日志采集状态，enable-采集中，disable-不可用，renew_doing-配置开启或关闭中</p>
     * @param array $MultiDrReadableInfo <p>多节点备机只读信息</p>
     * @param integer $IsDiskEncryptFlag <p>是否开启磁盘加密，1-开启，0-未开启</p>
     * @param integer $IsSafetyLimited <p>是否安全限制部分功能，0-没有限制，1-有限制。限制的功能有：修改可用区、迁移变配、DTS数据迁移等</p>
     * @param integer $IsSupportSA <p>是否支持创建SA权限账号，0-不支持，1-支持</p>
     * @param integer $SlowLogThreshold <p>慢SQL阈值，单位毫秒</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $PasswordPolicyStatus <p>密码复杂度增强状态</p><p>枚举值：</p><ul><li>0： 未开启</li><li>1： 开启中</li><li>2： 已开启</li><li>3： 开启失败</li></ul>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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

        if (array_key_exists("RegularBackupEnable",$param) and $param["RegularBackupEnable"] !== null) {
            $this->RegularBackupEnable = $param["RegularBackupEnable"];
        }

        if (array_key_exists("RegularBackupSaveDays",$param) and $param["RegularBackupSaveDays"] !== null) {
            $this->RegularBackupSaveDays = $param["RegularBackupSaveDays"];
        }

        if (array_key_exists("RegularBackupStrategy",$param) and $param["RegularBackupStrategy"] !== null) {
            $this->RegularBackupStrategy = $param["RegularBackupStrategy"];
        }

        if (array_key_exists("RegularBackupCounts",$param) and $param["RegularBackupCounts"] !== null) {
            $this->RegularBackupCounts = $param["RegularBackupCounts"];
        }

        if (array_key_exists("RegularBackupStartTime",$param) and $param["RegularBackupStartTime"] !== null) {
            $this->RegularBackupStartTime = $param["RegularBackupStartTime"];
        }

        if (array_key_exists("BlockedThreshold",$param) and $param["BlockedThreshold"] !== null) {
            $this->BlockedThreshold = $param["BlockedThreshold"];
        }

        if (array_key_exists("EventSaveDays",$param) and $param["EventSaveDays"] !== null) {
            $this->EventSaveDays = $param["EventSaveDays"];
        }

        if (array_key_exists("TDEConfig",$param) and $param["TDEConfig"] !== null) {
            $this->TDEConfig = new TDEConfigAttribute();
            $this->TDEConfig->deserialize($param["TDEConfig"]);
        }

        if (array_key_exists("SSLConfig",$param) and $param["SSLConfig"] !== null) {
            $this->SSLConfig = new SSLConfig();
            $this->SSLConfig->deserialize($param["SSLConfig"]);
        }

        if (array_key_exists("DrReadableInfo",$param) and $param["DrReadableInfo"] !== null) {
            $this->DrReadableInfo = new DrReadableInfo();
            $this->DrReadableInfo->deserialize($param["DrReadableInfo"]);
        }

        if (array_key_exists("OldVipList",$param) and $param["OldVipList"] !== null) {
            $this->OldVipList = [];
            foreach ($param["OldVipList"] as $key => $value){
                $obj = new OldVip();
                $obj->deserialize($value);
                array_push($this->OldVipList, $obj);
            }
        }

        if (array_key_exists("XEventStatus",$param) and $param["XEventStatus"] !== null) {
            $this->XEventStatus = $param["XEventStatus"];
        }

        if (array_key_exists("MultiDrReadableInfo",$param) and $param["MultiDrReadableInfo"] !== null) {
            $this->MultiDrReadableInfo = [];
            foreach ($param["MultiDrReadableInfo"] as $key => $value){
                $obj = new DrReadableInfo();
                $obj->deserialize($value);
                array_push($this->MultiDrReadableInfo, $obj);
            }
        }

        if (array_key_exists("IsDiskEncryptFlag",$param) and $param["IsDiskEncryptFlag"] !== null) {
            $this->IsDiskEncryptFlag = $param["IsDiskEncryptFlag"];
        }

        if (array_key_exists("IsSafetyLimited",$param) and $param["IsSafetyLimited"] !== null) {
            $this->IsSafetyLimited = $param["IsSafetyLimited"];
        }

        if (array_key_exists("IsSupportSA",$param) and $param["IsSupportSA"] !== null) {
            $this->IsSupportSA = $param["IsSupportSA"];
        }

        if (array_key_exists("SlowLogThreshold",$param) and $param["SlowLogThreshold"] !== null) {
            $this->SlowLogThreshold = $param["SlowLogThreshold"];
        }

        if (array_key_exists("PasswordPolicyStatus",$param) and $param["PasswordPolicyStatus"] !== null) {
            $this->PasswordPolicyStatus = $param["PasswordPolicyStatus"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
