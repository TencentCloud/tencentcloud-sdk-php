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
 * 资源组中的任务简要信息
 *
 * @method string getTaskId() 获取<p>任务ID</p>
 * @method void setTaskId(string $TaskId) 设置<p>任务ID</p>
 * @method string getTaskName() 获取<p>任务名称</p>
 * @method void setTaskName(string $TaskName) 设置<p>任务名称</p>
 * @method string getTaskType() 获取<p>任务类型</p>
 * @method void setTaskType(string $TaskType) 设置<p>任务类型</p>
 * @method string getTaskStatus() 获取<p>任务状态</p>
 * @method void setTaskStatus(string $TaskStatus) 设置<p>任务状态</p>
 * @method string getSubUin() 获取<p>任务创建者子账号UIN</p>
 * @method void setSubUin(string $SubUin) 设置<p>任务创建者子账号UIN</p>
 * @method string getSubUinName() 获取<p>任务创建者子账号名称</p>
 * @method void setSubUinName(string $SubUinName) 设置<p>任务创建者子账号名称</p>
 * @method string getStartTime() 获取<p>启动时间</p>
 * @method void setStartTime(string $StartTime) 设置<p>启动时间</p>
 * @method array getTaskResourceInfos() 获取<p>任务占用的资源信息</p>
 * @method void setTaskResourceInfos(array $TaskResourceInfos) 设置<p>任务占用的资源信息</p>
 * @method array getInstanceSet() 获取<p>任务调度到的节点信息</p>
 * @method void setInstanceSet(array $InstanceSet) 设置<p>任务调度到的节点信息</p>
 * @method array getPodNames() 获取<p>任务启动的Pod名</p>
 * @method void setPodNames(array $PodNames) 设置<p>任务启动的Pod名</p>
 */
class JobBrief extends AbstractModel
{
    /**
     * @var string <p>任务ID</p>
     */
    public $TaskId;

    /**
     * @var string <p>任务名称</p>
     */
    public $TaskName;

    /**
     * @var string <p>任务类型</p>
     */
    public $TaskType;

    /**
     * @var string <p>任务状态</p>
     */
    public $TaskStatus;

    /**
     * @var string <p>任务创建者子账号UIN</p>
     */
    public $SubUin;

    /**
     * @var string <p>任务创建者子账号名称</p>
     */
    public $SubUinName;

    /**
     * @var string <p>启动时间</p>
     */
    public $StartTime;

    /**
     * @var array <p>任务占用的资源信息</p>
     */
    public $TaskResourceInfos;

    /**
     * @var array <p>任务调度到的节点信息</p>
     */
    public $InstanceSet;

    /**
     * @var array <p>任务启动的Pod名</p>
     */
    public $PodNames;

    /**
     * @param string $TaskId <p>任务ID</p>
     * @param string $TaskName <p>任务名称</p>
     * @param string $TaskType <p>任务类型</p>
     * @param string $TaskStatus <p>任务状态</p>
     * @param string $SubUin <p>任务创建者子账号UIN</p>
     * @param string $SubUinName <p>任务创建者子账号名称</p>
     * @param string $StartTime <p>启动时间</p>
     * @param array $TaskResourceInfos <p>任务占用的资源信息</p>
     * @param array $InstanceSet <p>任务调度到的节点信息</p>
     * @param array $PodNames <p>任务启动的Pod名</p>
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

        if (array_key_exists("TaskName",$param) and $param["TaskName"] !== null) {
            $this->TaskName = $param["TaskName"];
        }

        if (array_key_exists("TaskType",$param) and $param["TaskType"] !== null) {
            $this->TaskType = $param["TaskType"];
        }

        if (array_key_exists("TaskStatus",$param) and $param["TaskStatus"] !== null) {
            $this->TaskStatus = $param["TaskStatus"];
        }

        if (array_key_exists("SubUin",$param) and $param["SubUin"] !== null) {
            $this->SubUin = $param["SubUin"];
        }

        if (array_key_exists("SubUinName",$param) and $param["SubUinName"] !== null) {
            $this->SubUinName = $param["SubUinName"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("TaskResourceInfos",$param) and $param["TaskResourceInfos"] !== null) {
            $this->TaskResourceInfos = [];
            foreach ($param["TaskResourceInfos"] as $key => $value){
                $obj = new TaskResourceInfo();
                $obj->deserialize($value);
                array_push($this->TaskResourceInfos, $obj);
            }
        }

        if (array_key_exists("InstanceSet",$param) and $param["InstanceSet"] !== null) {
            $this->InstanceSet = [];
            foreach ($param["InstanceSet"] as $key => $value){
                $obj = new ResourceInstanceInfo();
                $obj->deserialize($value);
                array_push($this->InstanceSet, $obj);
            }
        }

        if (array_key_exists("PodNames",$param) and $param["PodNames"] !== null) {
            $this->PodNames = $param["PodNames"];
        }
    }
}
