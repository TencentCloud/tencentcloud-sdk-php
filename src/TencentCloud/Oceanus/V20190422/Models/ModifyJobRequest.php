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
namespace TencentCloud\Oceanus\V20190422\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyJob请求参数结构体
 *
 * @method string getJobId() 获取<p>作业Id</p>
 * @method void setJobId(string $JobId) 设置<p>作业Id</p>
 * @method string getName() 获取<p>作业名称，支持长度小于50的中文/英文/数字/”-”/”_”/”.”，不能重名</p>
 * @method void setName(string $Name) 设置<p>作业名称，支持长度小于50的中文/英文/数字/”-”/”_”/”.”，不能重名</p>
 * @method string getRemark() 获取<p>描述</p>
 * @method void setRemark(string $Remark) 设置<p>描述</p>
 * @method string getTargetFolderId() 获取<p>拖拽文件需传入此参数</p>
 * @method void setTargetFolderId(string $TargetFolderId) 设置<p>拖拽文件需传入此参数</p>
 * @method string getWorkSpaceId() 获取<p>工作空间 SerialId</p>
 * @method void setWorkSpaceId(string $WorkSpaceId) 设置<p>工作空间 SerialId</p>
 * @method string getDescription() 获取<p>作业描述</p>
 * @method void setDescription(string $Description) 设置<p>作业描述</p>
 * @method integer getContinueAlarm() 获取<p>停止持续告警</p>
 * @method void setContinueAlarm(integer $ContinueAlarm) 设置<p>停止持续告警</p>
 * @method integer getScheduleEnabled() 获取<p>增量作业调度开关</p>
 * @method void setScheduleEnabled(integer $ScheduleEnabled) 设置<p>增量作业调度开关</p>
 */
class ModifyJobRequest extends AbstractModel
{
    /**
     * @var string <p>作业Id</p>
     */
    public $JobId;

    /**
     * @var string <p>作业名称，支持长度小于50的中文/英文/数字/”-”/”_”/”.”，不能重名</p>
     */
    public $Name;

    /**
     * @var string <p>描述</p>
     */
    public $Remark;

    /**
     * @var string <p>拖拽文件需传入此参数</p>
     */
    public $TargetFolderId;

    /**
     * @var string <p>工作空间 SerialId</p>
     */
    public $WorkSpaceId;

    /**
     * @var string <p>作业描述</p>
     */
    public $Description;

    /**
     * @var integer <p>停止持续告警</p>
     */
    public $ContinueAlarm;

    /**
     * @var integer <p>增量作业调度开关</p>
     */
    public $ScheduleEnabled;

    /**
     * @param string $JobId <p>作业Id</p>
     * @param string $Name <p>作业名称，支持长度小于50的中文/英文/数字/”-”/”_”/”.”，不能重名</p>
     * @param string $Remark <p>描述</p>
     * @param string $TargetFolderId <p>拖拽文件需传入此参数</p>
     * @param string $WorkSpaceId <p>工作空间 SerialId</p>
     * @param string $Description <p>作业描述</p>
     * @param integer $ContinueAlarm <p>停止持续告警</p>
     * @param integer $ScheduleEnabled <p>增量作业调度开关</p>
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
        if (array_key_exists("JobId",$param) and $param["JobId"] !== null) {
            $this->JobId = $param["JobId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("TargetFolderId",$param) and $param["TargetFolderId"] !== null) {
            $this->TargetFolderId = $param["TargetFolderId"];
        }

        if (array_key_exists("WorkSpaceId",$param) and $param["WorkSpaceId"] !== null) {
            $this->WorkSpaceId = $param["WorkSpaceId"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ContinueAlarm",$param) and $param["ContinueAlarm"] !== null) {
            $this->ContinueAlarm = $param["ContinueAlarm"];
        }

        if (array_key_exists("ScheduleEnabled",$param) and $param["ScheduleEnabled"] !== null) {
            $this->ScheduleEnabled = $param["ScheduleEnabled"];
        }
    }
}
