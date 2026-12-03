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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 逻辑任务下的一次执行记录摘要
 *
 * @method string getTaskId() 获取执行记录 ID（execution id）；切换详情及调用具体能力时使用
 * @method void setTaskId(string $TaskId) 设置执行记录 ID（execution id）；切换详情及调用具体能力时使用
 * @method integer getExecutionSeq() 获取逻辑任务内的执行序号，从 1 开始
 * @method void setExecutionSeq(integer $ExecutionSeq) 设置逻辑任务内的执行序号，从 1 开始
 * @method string getCreateTime() 获取本次执行创建/启动时间，RFC3339
 * @method void setCreateTime(string $CreateTime) 设置本次执行创建/启动时间，RFC3339
 * @method string getEndTime() 获取本次执行进入终态的时间，RFC3339；未终态时为空
 * @method void setEndTime(string $EndTime) 设置本次执行进入终态的时间，RFC3339；未终态时为空
 * @method string getStatus() 获取本次执行状态，枚举值与同类型列表项 Status 一致
 * @method void setStatus(string $Status) 设置本次执行状态，枚举值与同类型列表项 Status 一致
 * @method boolean getIsLatest() 获取是否为该逻辑任务下最新 execution（冗余展示字段）
 * @method void setIsLatest(boolean $IsLatest) 设置是否为该逻辑任务下最新 execution（冗余展示字段）
 */
class ExecutionRecord extends AbstractModel
{
    /**
     * @var string 执行记录 ID（execution id）；切换详情及调用具体能力时使用
     */
    public $TaskId;

    /**
     * @var integer 逻辑任务内的执行序号，从 1 开始
     */
    public $ExecutionSeq;

    /**
     * @var string 本次执行创建/启动时间，RFC3339
     */
    public $CreateTime;

    /**
     * @var string 本次执行进入终态的时间，RFC3339；未终态时为空
     */
    public $EndTime;

    /**
     * @var string 本次执行状态，枚举值与同类型列表项 Status 一致
     */
    public $Status;

    /**
     * @var boolean 是否为该逻辑任务下最新 execution（冗余展示字段）
     */
    public $IsLatest;

    /**
     * @param string $TaskId 执行记录 ID（execution id）；切换详情及调用具体能力时使用
     * @param integer $ExecutionSeq 逻辑任务内的执行序号，从 1 开始
     * @param string $CreateTime 本次执行创建/启动时间，RFC3339
     * @param string $EndTime 本次执行进入终态的时间，RFC3339；未终态时为空
     * @param string $Status 本次执行状态，枚举值与同类型列表项 Status 一致
     * @param boolean $IsLatest 是否为该逻辑任务下最新 execution（冗余展示字段）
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
        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("ExecutionSeq",$param) and $param["ExecutionSeq"] !== null) {
            $this->ExecutionSeq = $param["ExecutionSeq"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("IsLatest",$param) and $param["IsLatest"] !== null) {
            $this->IsLatest = $param["IsLatest"];
        }
    }
}
