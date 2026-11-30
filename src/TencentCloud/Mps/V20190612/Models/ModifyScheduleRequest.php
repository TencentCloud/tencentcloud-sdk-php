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
namespace TencentCloud\Mps\V20190612\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifySchedule请求参数结构体
 *
 * @method integer getScheduleId() 获取<p>编排唯一标识。</p>
 * @method void setScheduleId(integer $ScheduleId) 设置<p>编排唯一标识。</p>
 * @method string getScheduleName() 获取<p>编排名称。</p>
 * @method void setScheduleName(string $ScheduleName) 设置<p>编排名称。</p>
 * @method WorkflowTrigger getTrigger() 获取<p>编排绑定的触发规则。</p>
 * @method void setTrigger(WorkflowTrigger $Trigger) 设置<p>编排绑定的触发规则。</p>
 * @method array getActivities() 获取<p>编排任务列表。<br>注意：内部不允许部分更新，如果需要更新需全量提交编排任务列表。</p>
 * @method void setActivities(array $Activities) 设置<p>编排任务列表。<br>注意：内部不允许部分更新，如果需要更新需全量提交编排任务列表。</p>
 * @method TaskOutputStorage getOutputStorage() 获取<p>媒体处理的文件输出存储位置。</p>
 * @method void setOutputStorage(TaskOutputStorage $OutputStorage) 设置<p>媒体处理的文件输出存储位置。</p>
 * @method string getOutputDir() 获取<p>媒体处理生成的文件输出的目标目录，必须以 / 开头和结尾。<br>注意：如果设置为空，则表示取消老配置的OutputDir值。</p>
 * @method void setOutputDir(string $OutputDir) 设置<p>媒体处理生成的文件输出的目标目录，必须以 / 开头和结尾。<br>注意：如果设置为空，则表示取消老配置的OutputDir值。</p>
 * @method TaskNotifyConfig getTaskNotifyConfig() 获取<p>任务的事件通知配置。</p>
 * @method void setTaskNotifyConfig(TaskNotifyConfig $TaskNotifyConfig) 设置<p>任务的事件通知配置。</p>
 * @method string getResourceId() 获取<p>资源ID，需要保证对应资源是开启状态。</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源ID，需要保证对应资源是开启状态。</p>
 */
class ModifyScheduleRequest extends AbstractModel
{
    /**
     * @var integer <p>编排唯一标识。</p>
     */
    public $ScheduleId;

    /**
     * @var string <p>编排名称。</p>
     */
    public $ScheduleName;

    /**
     * @var WorkflowTrigger <p>编排绑定的触发规则。</p>
     */
    public $Trigger;

    /**
     * @var array <p>编排任务列表。<br>注意：内部不允许部分更新，如果需要更新需全量提交编排任务列表。</p>
     */
    public $Activities;

    /**
     * @var TaskOutputStorage <p>媒体处理的文件输出存储位置。</p>
     */
    public $OutputStorage;

    /**
     * @var string <p>媒体处理生成的文件输出的目标目录，必须以 / 开头和结尾。<br>注意：如果设置为空，则表示取消老配置的OutputDir值。</p>
     */
    public $OutputDir;

    /**
     * @var TaskNotifyConfig <p>任务的事件通知配置。</p>
     */
    public $TaskNotifyConfig;

    /**
     * @var string <p>资源ID，需要保证对应资源是开启状态。</p>
     */
    public $ResourceId;

    /**
     * @param integer $ScheduleId <p>编排唯一标识。</p>
     * @param string $ScheduleName <p>编排名称。</p>
     * @param WorkflowTrigger $Trigger <p>编排绑定的触发规则。</p>
     * @param array $Activities <p>编排任务列表。<br>注意：内部不允许部分更新，如果需要更新需全量提交编排任务列表。</p>
     * @param TaskOutputStorage $OutputStorage <p>媒体处理的文件输出存储位置。</p>
     * @param string $OutputDir <p>媒体处理生成的文件输出的目标目录，必须以 / 开头和结尾。<br>注意：如果设置为空，则表示取消老配置的OutputDir值。</p>
     * @param TaskNotifyConfig $TaskNotifyConfig <p>任务的事件通知配置。</p>
     * @param string $ResourceId <p>资源ID，需要保证对应资源是开启状态。</p>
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
        if (array_key_exists("ScheduleId",$param) and $param["ScheduleId"] !== null) {
            $this->ScheduleId = $param["ScheduleId"];
        }

        if (array_key_exists("ScheduleName",$param) and $param["ScheduleName"] !== null) {
            $this->ScheduleName = $param["ScheduleName"];
        }

        if (array_key_exists("Trigger",$param) and $param["Trigger"] !== null) {
            $this->Trigger = new WorkflowTrigger();
            $this->Trigger->deserialize($param["Trigger"]);
        }

        if (array_key_exists("Activities",$param) and $param["Activities"] !== null) {
            $this->Activities = [];
            foreach ($param["Activities"] as $key => $value){
                $obj = new Activity();
                $obj->deserialize($value);
                array_push($this->Activities, $obj);
            }
        }

        if (array_key_exists("OutputStorage",$param) and $param["OutputStorage"] !== null) {
            $this->OutputStorage = new TaskOutputStorage();
            $this->OutputStorage->deserialize($param["OutputStorage"]);
        }

        if (array_key_exists("OutputDir",$param) and $param["OutputDir"] !== null) {
            $this->OutputDir = $param["OutputDir"];
        }

        if (array_key_exists("TaskNotifyConfig",$param) and $param["TaskNotifyConfig"] !== null) {
            $this->TaskNotifyConfig = new TaskNotifyConfig();
            $this->TaskNotifyConfig->deserialize($param["TaskNotifyConfig"]);
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }
    }
}
