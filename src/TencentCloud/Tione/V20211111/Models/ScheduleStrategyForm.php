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
 * 表单模式调度策略参数
 *
 * @method integer getDefaultPriority() 获取<p>默认优先级 0-9</p>
 * @method void setDefaultPriority(integer $DefaultPriority) 设置<p>默认优先级 0-9</p>
 * @method string getQueuePolicy() 获取<p>排队策略</p>
 * @method void setQueuePolicy(string $QueuePolicy) 设置<p>排队策略</p>
 * @method boolean getDisablePreempt() 获取<p>是否禁用抢占</p>
 * @method void setDisablePreempt(boolean $DisablePreempt) 设置<p>是否禁用抢占</p>
 * @method array getPreemptiveTaskTypes() 获取<p>可被抢占的任务类型</p>
 * @method void setPreemptiveTaskTypes(array $PreemptiveTaskTypes) 设置<p>可被抢占的任务类型</p>
 */
class ScheduleStrategyForm extends AbstractModel
{
    /**
     * @var integer <p>默认优先级 0-9</p>
     */
    public $DefaultPriority;

    /**
     * @var string <p>排队策略</p>
     */
    public $QueuePolicy;

    /**
     * @var boolean <p>是否禁用抢占</p>
     */
    public $DisablePreempt;

    /**
     * @var array <p>可被抢占的任务类型</p>
     */
    public $PreemptiveTaskTypes;

    /**
     * @param integer $DefaultPriority <p>默认优先级 0-9</p>
     * @param string $QueuePolicy <p>排队策略</p>
     * @param boolean $DisablePreempt <p>是否禁用抢占</p>
     * @param array $PreemptiveTaskTypes <p>可被抢占的任务类型</p>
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
        if (array_key_exists("DefaultPriority",$param) and $param["DefaultPriority"] !== null) {
            $this->DefaultPriority = $param["DefaultPriority"];
        }

        if (array_key_exists("QueuePolicy",$param) and $param["QueuePolicy"] !== null) {
            $this->QueuePolicy = $param["QueuePolicy"];
        }

        if (array_key_exists("DisablePreempt",$param) and $param["DisablePreempt"] !== null) {
            $this->DisablePreempt = $param["DisablePreempt"];
        }

        if (array_key_exists("PreemptiveTaskTypes",$param) and $param["PreemptiveTaskTypes"] !== null) {
            $this->PreemptiveTaskTypes = $param["PreemptiveTaskTypes"];
        }
    }
}
