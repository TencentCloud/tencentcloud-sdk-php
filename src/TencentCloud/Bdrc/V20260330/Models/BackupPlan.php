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
namespace TencentCloud\Bdrc\V20260330\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 整机备份计划
 *
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method string getAutoBackupPolicyId() 获取<p>备份策略ID</p>
 * @method void setAutoBackupPolicyId(string $AutoBackupPolicyId) 设置<p>备份策略ID</p>
 * @method string getModifyTime() 获取<p>修改时间</p>
 * @method void setModifyTime(string $ModifyTime) 设置<p>修改时间</p>
 * @method string getCreateTime() 获取<p>创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p>
 * @method integer getAppId() 获取<p>APP ID。<b>仅运营端查询（AppId=1）时返回</b>；普通租户查询的响应中不包含该字段。</p>
 * @method void setAppId(integer $AppId) 设置<p>APP ID。<b>仅运营端查询（AppId=1）时返回</b>；普通租户查询的响应中不包含该字段。</p>
 * @method integer getBackupCount() 获取<p>备份数量</p>
 * @method void setBackupCount(integer $BackupCount) 设置<p>备份数量</p>
 * @method string getLastTriggerTime() 获取<p>上次执行时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLastTriggerTime(string $LastTriggerTime) 设置<p>上次执行时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLastTriggerError() 获取<p>上次执行错误信息，如果为空表示上次执行成功。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLastTriggerError(string $LastTriggerError) 设置<p>上次执行错误信息，如果为空表示上次执行成功。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLatestBackupState() 获取<p>备份计划最近一次备份的执行状态。该字段反映最近一次备份动作的结果，而非当前备份组的状态；备份点被删除不会改变该结果。若该备份计划从未触发过备份，则返回 null。</p><p>枚举值：</p><ul><li>SUCCESS： 最近一次备份成功</li><li>CREATING： 最近一次备份进行中</li><li>FAILED： 最近一次备份失败</li></ul><p>默认值：null</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLatestBackupState(string $LatestBackupState) 设置<p>备份计划最近一次备份的执行状态。该字段反映最近一次备份动作的结果，而非当前备份组的状态；备份点被删除不会改变该结果。若该备份计划从未触发过备份，则返回 null。</p><p>枚举值：</p><ul><li>SUCCESS： 最近一次备份成功</li><li>CREATING： 最近一次备份进行中</li><li>FAILED： 最近一次备份失败</li></ul><p>默认值：null</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class BackupPlan extends AbstractModel
{
    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var string <p>备份策略ID</p>
     */
    public $AutoBackupPolicyId;

    /**
     * @var string <p>修改时间</p>
     */
    public $ModifyTime;

    /**
     * @var string <p>创建时间</p>
     */
    public $CreateTime;

    /**
     * @var integer <p>APP ID。<b>仅运营端查询（AppId=1）时返回</b>；普通租户查询的响应中不包含该字段。</p>
     */
    public $AppId;

    /**
     * @var integer <p>备份数量</p>
     */
    public $BackupCount;

    /**
     * @var string <p>上次执行时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LastTriggerTime;

    /**
     * @var string <p>上次执行错误信息，如果为空表示上次执行成功。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LastTriggerError;

    /**
     * @var string <p>备份计划最近一次备份的执行状态。该字段反映最近一次备份动作的结果，而非当前备份组的状态；备份点被删除不会改变该结果。若该备份计划从未触发过备份，则返回 null。</p><p>枚举值：</p><ul><li>SUCCESS： 最近一次备份成功</li><li>CREATING： 最近一次备份进行中</li><li>FAILED： 最近一次备份失败</li></ul><p>默认值：null</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LatestBackupState;

    /**
     * @param string $InstanceId <p>实例ID</p>
     * @param string $AutoBackupPolicyId <p>备份策略ID</p>
     * @param string $ModifyTime <p>修改时间</p>
     * @param string $CreateTime <p>创建时间</p>
     * @param integer $AppId <p>APP ID。<b>仅运营端查询（AppId=1）时返回</b>；普通租户查询的响应中不包含该字段。</p>
     * @param integer $BackupCount <p>备份数量</p>
     * @param string $LastTriggerTime <p>上次执行时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LastTriggerError <p>上次执行错误信息，如果为空表示上次执行成功。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LatestBackupState <p>备份计划最近一次备份的执行状态。该字段反映最近一次备份动作的结果，而非当前备份组的状态；备份点被删除不会改变该结果。若该备份计划从未触发过备份，则返回 null。</p><p>枚举值：</p><ul><li>SUCCESS： 最近一次备份成功</li><li>CREATING： 最近一次备份进行中</li><li>FAILED： 最近一次备份失败</li></ul><p>默认值：null</p>
注意：此字段可能返回 null，表示取不到有效值。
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

        if (array_key_exists("AutoBackupPolicyId",$param) and $param["AutoBackupPolicyId"] !== null) {
            $this->AutoBackupPolicyId = $param["AutoBackupPolicyId"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("BackupCount",$param) and $param["BackupCount"] !== null) {
            $this->BackupCount = $param["BackupCount"];
        }

        if (array_key_exists("LastTriggerTime",$param) and $param["LastTriggerTime"] !== null) {
            $this->LastTriggerTime = $param["LastTriggerTime"];
        }

        if (array_key_exists("LastTriggerError",$param) and $param["LastTriggerError"] !== null) {
            $this->LastTriggerError = $param["LastTriggerError"];
        }

        if (array_key_exists("LatestBackupState",$param) and $param["LatestBackupState"] !== null) {
            $this->LatestBackupState = $param["LatestBackupState"];
        }
    }
}
