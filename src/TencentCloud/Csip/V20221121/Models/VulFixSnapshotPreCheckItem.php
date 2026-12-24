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
 * 无法创建或无法确认快照可用性的LH主机明细
 *
 * @method string getInstanceId() 获取主机实例ID
参数格式：形如lhins-xxxxxxxx
 * @method void setInstanceId(string $InstanceId) 设置主机实例ID
参数格式：形如lhins-xxxxxxxx
 * @method string getMachineName() 获取主机名称
 * @method void setMachineName(string $MachineName) 设置主机名称
 * @method string getRegion() 获取主机地域
 * @method void setRegion(string $Region) 设置主机地域
 * @method string getReasonCode() 获取快照异常原因码
枚举值：
SNAPSHOT_QUOTA_EXHAUSTED：快照配额已用满
SNAPSHOT_QUOTA_INSUFFICIENT：剩余配额不足以覆盖本次任务
SNAPSHOT_BUNDLE_NOT_SUPPORTED：当前实例套餐不支持创建快照
SNAPSHOT_CHECK_FAILED：快照可用性检查失败
 * @method void setReasonCode(string $ReasonCode) 设置快照异常原因码
枚举值：
SNAPSHOT_QUOTA_EXHAUSTED：快照配额已用满
SNAPSHOT_QUOTA_INSUFFICIENT：剩余配额不足以覆盖本次任务
SNAPSHOT_BUNDLE_NOT_SUPPORTED：当前实例套餐不支持创建快照
SNAPSHOT_CHECK_FAILED：快照可用性检查失败
 * @method string getReasonMessage() 获取快照异常原因描述
 * @method void setReasonMessage(string $ReasonMessage) 设置快照异常原因描述
 */
class VulFixSnapshotPreCheckItem extends AbstractModel
{
    /**
     * @var string 主机实例ID
参数格式：形如lhins-xxxxxxxx
     */
    public $InstanceId;

    /**
     * @var string 主机名称
     */
    public $MachineName;

    /**
     * @var string 主机地域
     */
    public $Region;

    /**
     * @var string 快照异常原因码
枚举值：
SNAPSHOT_QUOTA_EXHAUSTED：快照配额已用满
SNAPSHOT_QUOTA_INSUFFICIENT：剩余配额不足以覆盖本次任务
SNAPSHOT_BUNDLE_NOT_SUPPORTED：当前实例套餐不支持创建快照
SNAPSHOT_CHECK_FAILED：快照可用性检查失败
     */
    public $ReasonCode;

    /**
     * @var string 快照异常原因描述
     */
    public $ReasonMessage;

    /**
     * @param string $InstanceId 主机实例ID
参数格式：形如lhins-xxxxxxxx
     * @param string $MachineName 主机名称
     * @param string $Region 主机地域
     * @param string $ReasonCode 快照异常原因码
枚举值：
SNAPSHOT_QUOTA_EXHAUSTED：快照配额已用满
SNAPSHOT_QUOTA_INSUFFICIENT：剩余配额不足以覆盖本次任务
SNAPSHOT_BUNDLE_NOT_SUPPORTED：当前实例套餐不支持创建快照
SNAPSHOT_CHECK_FAILED：快照可用性检查失败
     * @param string $ReasonMessage 快照异常原因描述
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

        if (array_key_exists("MachineName",$param) and $param["MachineName"] !== null) {
            $this->MachineName = $param["MachineName"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("ReasonCode",$param) and $param["ReasonCode"] !== null) {
            $this->ReasonCode = $param["ReasonCode"];
        }

        if (array_key_exists("ReasonMessage",$param) and $param["ReasonMessage"] !== null) {
            $this->ReasonMessage = $param["ReasonMessage"];
        }
    }
}
