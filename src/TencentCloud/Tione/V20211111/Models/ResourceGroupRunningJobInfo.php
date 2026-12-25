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
 * 资源组运行中的任务信息
 *
 * @method string getTaskType() 获取<p>任务类型</p>
 * @method void setTaskType(string $TaskType) 设置<p>任务类型</p>
 * @method string getTaskId() 获取<p>任务 ID</p>
 * @method void setTaskId(string $TaskId) 设置<p>任务 ID</p>
 * @method string getTaskName() 获取<p>任务名称</p>
 * @method void setTaskName(string $TaskName) 设置<p>任务名称</p>
 * @method string getTaskInstanceId() 获取<p>任务运行实例ID</p>
 * @method void setTaskInstanceId(string $TaskInstanceId) 设置<p>任务运行实例ID</p>
 * @method integer getRunningSeconds() 获取<p>占用资源的时长，单位秒</p>
 * @method void setRunningSeconds(integer $RunningSeconds) 设置<p>占用资源的时长，单位秒</p>
 * @method array getTaskResourceInfos() 获取<p>资源配置信息</p>
 * @method void setTaskResourceInfos(array $TaskResourceInfos) 设置<p>资源配置信息</p>
 * @method string getUin() 获取<p>用户UIN</p>
 * @method void setUin(string $Uin) 设置<p>用户UIN</p>
 * @method string getSubUin() 获取<p>子账号UIN</p>
 * @method void setSubUin(string $SubUin) 设置<p>子账号UIN</p>
 * @method string getSubUinName() 获取<p>子账号名称</p>
 * @method void setSubUinName(string $SubUinName) 设置<p>子账号名称</p>
 * @method integer getTaskGpuUtilizationAvg() 获取<p>GPU平均利用率</p>
 * @method void setTaskGpuUtilizationAvg(integer $TaskGpuUtilizationAvg) 设置<p>GPU平均利用率</p>
 * @method integer getTaskGpuUtilizationMax() 获取<p>GPU最大利用率</p>
 * @method void setTaskGpuUtilizationMax(integer $TaskGpuUtilizationMax) 设置<p>GPU最大利用率</p>
 * @method array getInstanceSet() 获取<p>资源组节点信息</p>
 * @method void setInstanceSet(array $InstanceSet) 设置<p>资源组节点信息</p>
 * @method string getCreateTime() 获取<p>任务创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>任务创建时间</p>
 * @method array getPodNames() 获取<p>运行的pod的名称</p>
 * @method void setPodNames(array $PodNames) 设置<p>运行的pod的名称</p>
 * @method array getTags() 获取<p>标签信息</p>
 * @method void setTags(array $Tags) 设置<p>标签信息</p>
 * @method WorkspaceBriefInfo getWorkspaceBriefInfo() 获取<p>任务所在的工作空间信息</p>
 * @method void setWorkspaceBriefInfo(WorkspaceBriefInfo $WorkspaceBriefInfo) 设置<p>任务所在的工作空间信息</p>
 * @method string getOriginalTaskId() 获取<p>源头任务ID</p>
 * @method void setOriginalTaskId(string $OriginalTaskId) 设置<p>源头任务ID</p>
 * @method integer getPriority() 获取<p>任务运行优先级 0-9（0 为最高），默认值为5</p>
 * @method void setPriority(integer $Priority) 设置<p>任务运行优先级 0-9（0 为最高），默认值为5</p>
 */
class ResourceGroupRunningJobInfo extends AbstractModel
{
    /**
     * @var string <p>任务类型</p>
     */
    public $TaskType;

    /**
     * @var string <p>任务 ID</p>
     */
    public $TaskId;

    /**
     * @var string <p>任务名称</p>
     */
    public $TaskName;

    /**
     * @var string <p>任务运行实例ID</p>
     */
    public $TaskInstanceId;

    /**
     * @var integer <p>占用资源的时长，单位秒</p>
     */
    public $RunningSeconds;

    /**
     * @var array <p>资源配置信息</p>
     */
    public $TaskResourceInfos;

    /**
     * @var string <p>用户UIN</p>
     */
    public $Uin;

    /**
     * @var string <p>子账号UIN</p>
     */
    public $SubUin;

    /**
     * @var string <p>子账号名称</p>
     */
    public $SubUinName;

    /**
     * @var integer <p>GPU平均利用率</p>
     */
    public $TaskGpuUtilizationAvg;

    /**
     * @var integer <p>GPU最大利用率</p>
     */
    public $TaskGpuUtilizationMax;

    /**
     * @var array <p>资源组节点信息</p>
     */
    public $InstanceSet;

    /**
     * @var string <p>任务创建时间</p>
     */
    public $CreateTime;

    /**
     * @var array <p>运行的pod的名称</p>
     */
    public $PodNames;

    /**
     * @var array <p>标签信息</p>
     */
    public $Tags;

    /**
     * @var WorkspaceBriefInfo <p>任务所在的工作空间信息</p>
     */
    public $WorkspaceBriefInfo;

    /**
     * @var string <p>源头任务ID</p>
     */
    public $OriginalTaskId;

    /**
     * @var integer <p>任务运行优先级 0-9（0 为最高），默认值为5</p>
     */
    public $Priority;

    /**
     * @param string $TaskType <p>任务类型</p>
     * @param string $TaskId <p>任务 ID</p>
     * @param string $TaskName <p>任务名称</p>
     * @param string $TaskInstanceId <p>任务运行实例ID</p>
     * @param integer $RunningSeconds <p>占用资源的时长，单位秒</p>
     * @param array $TaskResourceInfos <p>资源配置信息</p>
     * @param string $Uin <p>用户UIN</p>
     * @param string $SubUin <p>子账号UIN</p>
     * @param string $SubUinName <p>子账号名称</p>
     * @param integer $TaskGpuUtilizationAvg <p>GPU平均利用率</p>
     * @param integer $TaskGpuUtilizationMax <p>GPU最大利用率</p>
     * @param array $InstanceSet <p>资源组节点信息</p>
     * @param string $CreateTime <p>任务创建时间</p>
     * @param array $PodNames <p>运行的pod的名称</p>
     * @param array $Tags <p>标签信息</p>
     * @param WorkspaceBriefInfo $WorkspaceBriefInfo <p>任务所在的工作空间信息</p>
     * @param string $OriginalTaskId <p>源头任务ID</p>
     * @param integer $Priority <p>任务运行优先级 0-9（0 为最高），默认值为5</p>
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
        if (array_key_exists("TaskType",$param) and $param["TaskType"] !== null) {
            $this->TaskType = $param["TaskType"];
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("TaskName",$param) and $param["TaskName"] !== null) {
            $this->TaskName = $param["TaskName"];
        }

        if (array_key_exists("TaskInstanceId",$param) and $param["TaskInstanceId"] !== null) {
            $this->TaskInstanceId = $param["TaskInstanceId"];
        }

        if (array_key_exists("RunningSeconds",$param) and $param["RunningSeconds"] !== null) {
            $this->RunningSeconds = $param["RunningSeconds"];
        }

        if (array_key_exists("TaskResourceInfos",$param) and $param["TaskResourceInfos"] !== null) {
            $this->TaskResourceInfos = [];
            foreach ($param["TaskResourceInfos"] as $key => $value){
                $obj = new TaskResourceInfo();
                $obj->deserialize($value);
                array_push($this->TaskResourceInfos, $obj);
            }
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("SubUin",$param) and $param["SubUin"] !== null) {
            $this->SubUin = $param["SubUin"];
        }

        if (array_key_exists("SubUinName",$param) and $param["SubUinName"] !== null) {
            $this->SubUinName = $param["SubUinName"];
        }

        if (array_key_exists("TaskGpuUtilizationAvg",$param) and $param["TaskGpuUtilizationAvg"] !== null) {
            $this->TaskGpuUtilizationAvg = $param["TaskGpuUtilizationAvg"];
        }

        if (array_key_exists("TaskGpuUtilizationMax",$param) and $param["TaskGpuUtilizationMax"] !== null) {
            $this->TaskGpuUtilizationMax = $param["TaskGpuUtilizationMax"];
        }

        if (array_key_exists("InstanceSet",$param) and $param["InstanceSet"] !== null) {
            $this->InstanceSet = [];
            foreach ($param["InstanceSet"] as $key => $value){
                $obj = new ResourceInstanceInfo();
                $obj->deserialize($value);
                array_push($this->InstanceSet, $obj);
            }
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("PodNames",$param) and $param["PodNames"] !== null) {
            $this->PodNames = $param["PodNames"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("WorkspaceBriefInfo",$param) and $param["WorkspaceBriefInfo"] !== null) {
            $this->WorkspaceBriefInfo = new WorkspaceBriefInfo();
            $this->WorkspaceBriefInfo->deserialize($param["WorkspaceBriefInfo"]);
        }

        if (array_key_exists("OriginalTaskId",$param) and $param["OriginalTaskId"] !== null) {
            $this->OriginalTaskId = $param["OriginalTaskId"];
        }

        if (array_key_exists("Priority",$param) and $param["Priority"] !== null) {
            $this->Priority = $param["Priority"];
        }
    }
}
