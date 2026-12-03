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
namespace TencentCloud\Adp\V20260520\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 消息斜杠命令
 *
 * @method string getArgs() 获取<p>命令参数；一期为空</p>
 * @method void setArgs(string $Args) 设置<p>命令参数；一期为空</p>
 * @method string getName() 获取<p>命令名，一期仅支持 goal</p>
 * @method void setName(string $Name) 设置<p>命令名，一期仅支持 goal</p>
 * @method integer getStatus() 获取<p>命令执行状态</p><p>枚举值：</p><ul><li>0： 未指定</li><li>1： 执行中：创建目标后进入执行状态</li><li>2： 已暂停：用户停止生成</li><li>3： 已完成：模型标记目标已达成</li><li>4： 已阻塞：模型标记遇到阻塞或系统熔断</li><li>5： 预算耗尽：执行步数预算耗尽</li><li>6： 失败：Run 执行出错或被审核中断</li></ul>
 * @method void setStatus(integer $Status) 设置<p>命令执行状态</p><p>枚举值：</p><ul><li>0： 未指定</li><li>1： 执行中：创建目标后进入执行状态</li><li>2： 已暂停：用户停止生成</li><li>3： 已完成：模型标记目标已达成</li><li>4： 已阻塞：模型标记遇到阻塞或系统熔断</li><li>5： 预算耗尽：执行步数预算耗尽</li><li>6： 失败：Run 执行出错或被审核中断</li></ul>
 * @method string getReason() 获取<p>命令结束原因</p>
 * @method void setReason(string $Reason) 设置<p>命令结束原因</p>
 * @method integer getRound() 获取<p>命令运行步数</p>
 * @method void setRound(integer $Round) 设置<p>命令运行步数</p>
 * @method string getStartTime() 获取<p>命令开始时间（毫秒级时间戳）</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method void setStartTime(string $StartTime) 设置<p>命令开始时间（毫秒级时间戳）</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method string getEndTime() 获取<p>命令结束时间（毫秒级时间戳）</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method void setEndTime(string $EndTime) 设置<p>命令结束时间（毫秒级时间戳）</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method string getElapsedMs() 获取<p>命令耗时（毫秒）</p>
 * @method void setElapsedMs(string $ElapsedMs) 设置<p>命令耗时（毫秒）</p>
 */
class CommandExecutionInfo extends AbstractModel
{
    /**
     * @var string <p>命令参数；一期为空</p>
     */
    public $Args;

    /**
     * @var string <p>命令名，一期仅支持 goal</p>
     */
    public $Name;

    /**
     * @var integer <p>命令执行状态</p><p>枚举值：</p><ul><li>0： 未指定</li><li>1： 执行中：创建目标后进入执行状态</li><li>2： 已暂停：用户停止生成</li><li>3： 已完成：模型标记目标已达成</li><li>4： 已阻塞：模型标记遇到阻塞或系统熔断</li><li>5： 预算耗尽：执行步数预算耗尽</li><li>6： 失败：Run 执行出错或被审核中断</li></ul>
     */
    public $Status;

    /**
     * @var string <p>命令结束原因</p>
     */
    public $Reason;

    /**
     * @var integer <p>命令运行步数</p>
     */
    public $Round;

    /**
     * @var string <p>命令开始时间（毫秒级时间戳）</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     */
    public $StartTime;

    /**
     * @var string <p>命令结束时间（毫秒级时间戳）</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     */
    public $EndTime;

    /**
     * @var string <p>命令耗时（毫秒）</p>
     */
    public $ElapsedMs;

    /**
     * @param string $Args <p>命令参数；一期为空</p>
     * @param string $Name <p>命令名，一期仅支持 goal</p>
     * @param integer $Status <p>命令执行状态</p><p>枚举值：</p><ul><li>0： 未指定</li><li>1： 执行中：创建目标后进入执行状态</li><li>2： 已暂停：用户停止生成</li><li>3： 已完成：模型标记目标已达成</li><li>4： 已阻塞：模型标记遇到阻塞或系统熔断</li><li>5： 预算耗尽：执行步数预算耗尽</li><li>6： 失败：Run 执行出错或被审核中断</li></ul>
     * @param string $Reason <p>命令结束原因</p>
     * @param integer $Round <p>命令运行步数</p>
     * @param string $StartTime <p>命令开始时间（毫秒级时间戳）</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     * @param string $EndTime <p>命令结束时间（毫秒级时间戳）</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     * @param string $ElapsedMs <p>命令耗时（毫秒）</p>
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
        if (array_key_exists("Args",$param) and $param["Args"] !== null) {
            $this->Args = $param["Args"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Reason",$param) and $param["Reason"] !== null) {
            $this->Reason = $param["Reason"];
        }

        if (array_key_exists("Round",$param) and $param["Round"] !== null) {
            $this->Round = $param["Round"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("ElapsedMs",$param) and $param["ElapsedMs"] !== null) {
            $this->ElapsedMs = $param["ElapsedMs"];
        }
    }
}
