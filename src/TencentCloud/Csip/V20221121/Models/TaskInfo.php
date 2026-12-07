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
 * 检测任务信息
 *
 * @method string getScanTime() 获取<p>检测时间</p>
 * @method void setScanTime(string $ScanTime) 设置<p>检测时间</p>
 * @method string getTaskID() 获取<p>任务ID</p>
 * @method void setTaskID(string $TaskID) 设置<p>任务ID</p>
 * @method string getStatus() 获取<p>任务状态</p><p>枚举值：</p><ul><li>completed： 任务完成</li><li>failed： 任务失败</li><li>running： 任务进行中</li></ul>
 * @method void setStatus(string $Status) 设置<p>任务状态</p><p>枚举值：</p><ul><li>completed： 任务完成</li><li>failed： 任务失败</li><li>running： 任务进行中</li></ul>
 * @method integer getProgress() 获取<p>任务进度</p>
 * @method void setProgress(integer $Progress) 设置<p>任务进度</p>
 * @method integer getSubTaskTotal() 获取<p>子任务总数量</p>
 * @method void setSubTaskTotal(integer $SubTaskTotal) 设置<p>子任务总数量</p>
 * @method integer getSubTaskFinished() 获取<p>已完成的子任务数量</p>
 * @method void setSubTaskFinished(integer $SubTaskFinished) 设置<p>已完成的子任务数量</p>
 */
class TaskInfo extends AbstractModel
{
    /**
     * @var string <p>检测时间</p>
     */
    public $ScanTime;

    /**
     * @var string <p>任务ID</p>
     */
    public $TaskID;

    /**
     * @var string <p>任务状态</p><p>枚举值：</p><ul><li>completed： 任务完成</li><li>failed： 任务失败</li><li>running： 任务进行中</li></ul>
     */
    public $Status;

    /**
     * @var integer <p>任务进度</p>
     */
    public $Progress;

    /**
     * @var integer <p>子任务总数量</p>
     */
    public $SubTaskTotal;

    /**
     * @var integer <p>已完成的子任务数量</p>
     */
    public $SubTaskFinished;

    /**
     * @param string $ScanTime <p>检测时间</p>
     * @param string $TaskID <p>任务ID</p>
     * @param string $Status <p>任务状态</p><p>枚举值：</p><ul><li>completed： 任务完成</li><li>failed： 任务失败</li><li>running： 任务进行中</li></ul>
     * @param integer $Progress <p>任务进度</p>
     * @param integer $SubTaskTotal <p>子任务总数量</p>
     * @param integer $SubTaskFinished <p>已完成的子任务数量</p>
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
        if (array_key_exists("ScanTime",$param) and $param["ScanTime"] !== null) {
            $this->ScanTime = $param["ScanTime"];
        }

        if (array_key_exists("TaskID",$param) and $param["TaskID"] !== null) {
            $this->TaskID = $param["TaskID"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Progress",$param) and $param["Progress"] !== null) {
            $this->Progress = $param["Progress"];
        }

        if (array_key_exists("SubTaskTotal",$param) and $param["SubTaskTotal"] !== null) {
            $this->SubTaskTotal = $param["SubTaskTotal"];
        }

        if (array_key_exists("SubTaskFinished",$param) and $param["SubTaskFinished"] !== null) {
            $this->SubTaskFinished = $param["SubTaskFinished"];
        }
    }
}
