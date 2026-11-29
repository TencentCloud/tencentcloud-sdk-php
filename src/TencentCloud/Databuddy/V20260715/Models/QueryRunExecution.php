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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SQL脚本子查询执行记录
 *
 * @method string getContent() 获取<p>子查询执行内容</p>
 * @method void setContent(string $Content) 设置<p>子查询执行内容</p>
 * @method string getEndTime() 获取<p>结束执行时间(秒)</p>
 * @method void setEndTime(string $EndTime) 设置<p>结束执行时间(秒)</p>
 * @method string getErrorMessage() 获取<p>执行失败的错误信息</p>
 * @method void setErrorMessage(string $ErrorMessage) 设置<p>执行失败的错误信息</p>
 * @method string getExecutionId() 获取<p>子查询执行ID</p>
 * @method void setExecutionId(string $ExecutionId) 设置<p>子查询执行ID</p>
 * @method string getExecutionName() 获取<p>子查询名称</p>
 * @method void setExecutionName(string $ExecutionName) 设置<p>子查询名称</p>
 * @method string getStartTime() 获取<p>开始执行时间(秒)</p>
 * @method void setStartTime(string $StartTime) 设置<p>开始执行时间(秒)</p>
 * @method string getStatus() 获取<p>子查询状态</p>
 * @method void setStatus(string $Status) 设置<p>子查询状态</p>
 * @method string getTimeCost() 获取<p>执行耗时(毫秒)</p>
 * @method void setTimeCost(string $TimeCost) 设置<p>执行耗时(毫秒)</p>
 */
class QueryRunExecution extends AbstractModel
{
    /**
     * @var string <p>子查询执行内容</p>
     */
    public $Content;

    /**
     * @var string <p>结束执行时间(秒)</p>
     */
    public $EndTime;

    /**
     * @var string <p>执行失败的错误信息</p>
     */
    public $ErrorMessage;

    /**
     * @var string <p>子查询执行ID</p>
     */
    public $ExecutionId;

    /**
     * @var string <p>子查询名称</p>
     */
    public $ExecutionName;

    /**
     * @var string <p>开始执行时间(秒)</p>
     */
    public $StartTime;

    /**
     * @var string <p>子查询状态</p>
     */
    public $Status;

    /**
     * @var string <p>执行耗时(毫秒)</p>
     */
    public $TimeCost;

    /**
     * @param string $Content <p>子查询执行内容</p>
     * @param string $EndTime <p>结束执行时间(秒)</p>
     * @param string $ErrorMessage <p>执行失败的错误信息</p>
     * @param string $ExecutionId <p>子查询执行ID</p>
     * @param string $ExecutionName <p>子查询名称</p>
     * @param string $StartTime <p>开始执行时间(秒)</p>
     * @param string $Status <p>子查询状态</p>
     * @param string $TimeCost <p>执行耗时(毫秒)</p>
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
        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }

        if (array_key_exists("ExecutionId",$param) and $param["ExecutionId"] !== null) {
            $this->ExecutionId = $param["ExecutionId"];
        }

        if (array_key_exists("ExecutionName",$param) and $param["ExecutionName"] !== null) {
            $this->ExecutionName = $param["ExecutionName"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("TimeCost",$param) and $param["TimeCost"] !== null) {
            $this->TimeCost = $param["TimeCost"];
        }
    }
}
