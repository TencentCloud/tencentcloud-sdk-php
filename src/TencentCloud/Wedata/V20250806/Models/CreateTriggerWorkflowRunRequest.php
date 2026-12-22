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
namespace TencentCloud\Wedata\V20250806\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateTriggerWorkflowRun请求参数结构体
 *
 * @method string getProjectId() 获取<p>项目ID</p>
 * @method void setProjectId(string $ProjectId) 设置<p>项目ID</p>
 * @method string getWorkflowId() 获取<p>工作流ID</p>
 * @method void setWorkflowId(string $WorkflowId) 设置<p>工作流ID</p>
 * @method array getAdvancedParams() 获取<p>自定义运行参数，如果为空或者null则使用工作流最新配置</p>
 * @method void setAdvancedParams(array $AdvancedParams) 设置<p>自定义运行参数，如果为空或者null则使用工作流最新配置</p>
 * @method array getTaskIds() 获取<p>本次需要运行指定的任务ID集合，如果为null或为空则运行全部</p>
 * @method void setTaskIds(array $TaskIds) 设置<p>本次需要运行指定的任务ID集合，如果为null或为空则运行全部</p>
 * @method string getSchedulingResourceGroupId() 获取<p>指定的调度资源组id，为空默认原资源组</p>
 * @method void setSchedulingResourceGroupId(string $SchedulingResourceGroupId) 设置<p>指定的调度资源组id，为空默认原资源组</p>
 * @method string getIntegrationResourceGroupId() 获取<p>指定的集成资源组id，为空默认原资源组</p>
 * @method void setIntegrationResourceGroupId(string $IntegrationResourceGroupId) 设置<p>指定的集成资源组id，为空默认原资源组</p>
 * @method integer getExecuteType() 获取<p>运行类型</p><p>枚举值：</p><ul><li>1： 普通运行</li><li>2： 高级运行</li><li>3： 重新启动持续运行的工作流</li></ul><p>普通运行和高级运行无需传入，系统根据 AdvancedParams 是否传入自动推断。重新启动(3)必须显式传入</p>
 * @method void setExecuteType(integer $ExecuteType) 设置<p>运行类型</p><p>枚举值：</p><ul><li>1： 普通运行</li><li>2： 高级运行</li><li>3： 重新启动持续运行的工作流</li></ul><p>普通运行和高级运行无需传入，系统根据 AdvancedParams 是否传入自动推断。重新启动(3)必须显式传入</p>
 */
class CreateTriggerWorkflowRunRequest extends AbstractModel
{
    /**
     * @var string <p>项目ID</p>
     */
    public $ProjectId;

    /**
     * @var string <p>工作流ID</p>
     */
    public $WorkflowId;

    /**
     * @var array <p>自定义运行参数，如果为空或者null则使用工作流最新配置</p>
     */
    public $AdvancedParams;

    /**
     * @var array <p>本次需要运行指定的任务ID集合，如果为null或为空则运行全部</p>
     */
    public $TaskIds;

    /**
     * @var string <p>指定的调度资源组id，为空默认原资源组</p>
     */
    public $SchedulingResourceGroupId;

    /**
     * @var string <p>指定的集成资源组id，为空默认原资源组</p>
     */
    public $IntegrationResourceGroupId;

    /**
     * @var integer <p>运行类型</p><p>枚举值：</p><ul><li>1： 普通运行</li><li>2： 高级运行</li><li>3： 重新启动持续运行的工作流</li></ul><p>普通运行和高级运行无需传入，系统根据 AdvancedParams 是否传入自动推断。重新启动(3)必须显式传入</p>
     */
    public $ExecuteType;

    /**
     * @param string $ProjectId <p>项目ID</p>
     * @param string $WorkflowId <p>工作流ID</p>
     * @param array $AdvancedParams <p>自定义运行参数，如果为空或者null则使用工作流最新配置</p>
     * @param array $TaskIds <p>本次需要运行指定的任务ID集合，如果为null或为空则运行全部</p>
     * @param string $SchedulingResourceGroupId <p>指定的调度资源组id，为空默认原资源组</p>
     * @param string $IntegrationResourceGroupId <p>指定的集成资源组id，为空默认原资源组</p>
     * @param integer $ExecuteType <p>运行类型</p><p>枚举值：</p><ul><li>1： 普通运行</li><li>2： 高级运行</li><li>3： 重新启动持续运行的工作流</li></ul><p>普通运行和高级运行无需传入，系统根据 AdvancedParams 是否传入自动推断。重新启动(3)必须显式传入</p>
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
        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("WorkflowId",$param) and $param["WorkflowId"] !== null) {
            $this->WorkflowId = $param["WorkflowId"];
        }

        if (array_key_exists("AdvancedParams",$param) and $param["AdvancedParams"] !== null) {
            $this->AdvancedParams = [];
            foreach ($param["AdvancedParams"] as $key => $value){
                $obj = new SchedulingParameter();
                $obj->deserialize($value);
                array_push($this->AdvancedParams, $obj);
            }
        }

        if (array_key_exists("TaskIds",$param) and $param["TaskIds"] !== null) {
            $this->TaskIds = $param["TaskIds"];
        }

        if (array_key_exists("SchedulingResourceGroupId",$param) and $param["SchedulingResourceGroupId"] !== null) {
            $this->SchedulingResourceGroupId = $param["SchedulingResourceGroupId"];
        }

        if (array_key_exists("IntegrationResourceGroupId",$param) and $param["IntegrationResourceGroupId"] !== null) {
            $this->IntegrationResourceGroupId = $param["IntegrationResourceGroupId"];
        }

        if (array_key_exists("ExecuteType",$param) and $param["ExecuteType"] !== null) {
            $this->ExecuteType = $param["ExecuteType"];
        }
    }
}
