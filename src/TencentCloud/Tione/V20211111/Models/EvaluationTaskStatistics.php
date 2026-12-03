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
 * 评测列表顶部的逻辑任务统计；统计单位是逻辑任务的 latest execution，不受列表筛选和分页影响
 *
 * @method integer getTotalTaskCount() 获取权限范围内的逻辑任务总数
 * @method void setTotalTaskCount(integer $TotalTaskCount) 设置权限范围内的逻辑任务总数
 * @method integer getCompletedTaskCount() 获取latest execution 状态为 COMPLETED 的逻辑任务数
 * @method void setCompletedTaskCount(integer $CompletedTaskCount) 设置latest execution 状态为 COMPLETED 的逻辑任务数
 * @method integer getEvaluatingTaskCount() 获取latest execution 状态为 EVALUATING 的逻辑任务数
 * @method void setEvaluatingTaskCount(integer $EvaluatingTaskCount) 设置latest execution 状态为 EVALUATING 的逻辑任务数
 * @method integer getTemplateTaskCount() 获取latest execution 由评测模板创建的逻辑任务数
 * @method void setTemplateTaskCount(integer $TemplateTaskCount) 设置latest execution 由评测模板创建的逻辑任务数
 */
class EvaluationTaskStatistics extends AbstractModel
{
    /**
     * @var integer 权限范围内的逻辑任务总数
     */
    public $TotalTaskCount;

    /**
     * @var integer latest execution 状态为 COMPLETED 的逻辑任务数
     */
    public $CompletedTaskCount;

    /**
     * @var integer latest execution 状态为 EVALUATING 的逻辑任务数
     */
    public $EvaluatingTaskCount;

    /**
     * @var integer latest execution 由评测模板创建的逻辑任务数
     */
    public $TemplateTaskCount;

    /**
     * @param integer $TotalTaskCount 权限范围内的逻辑任务总数
     * @param integer $CompletedTaskCount latest execution 状态为 COMPLETED 的逻辑任务数
     * @param integer $EvaluatingTaskCount latest execution 状态为 EVALUATING 的逻辑任务数
     * @param integer $TemplateTaskCount latest execution 由评测模板创建的逻辑任务数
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
        if (array_key_exists("TotalTaskCount",$param) and $param["TotalTaskCount"] !== null) {
            $this->TotalTaskCount = $param["TotalTaskCount"];
        }

        if (array_key_exists("CompletedTaskCount",$param) and $param["CompletedTaskCount"] !== null) {
            $this->CompletedTaskCount = $param["CompletedTaskCount"];
        }

        if (array_key_exists("EvaluatingTaskCount",$param) and $param["EvaluatingTaskCount"] !== null) {
            $this->EvaluatingTaskCount = $param["EvaluatingTaskCount"];
        }

        if (array_key_exists("TemplateTaskCount",$param) and $param["TemplateTaskCount"] !== null) {
            $this->TemplateTaskCount = $param["TemplateTaskCount"];
        }
    }
}
