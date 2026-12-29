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
namespace TencentCloud\Cdwdoris\V20211228\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 实例可升级的内核版本信息及预约升级信息。
 *
 * @method string getTargetVersion() 获取<p>目标内核版本号</p>
 * @method void setTargetVersion(string $TargetVersion) 设置<p>目标内核版本号</p>
 * @method string getTargetBuildVersion() 获取<p>目标内核完整构建版本号</p>
 * @method void setTargetBuildVersion(string $TargetBuildVersion) 设置<p>目标内核完整构建版本号</p>
 * @method string getUpgradeContent() 获取<p>内核版本升级内容说明</p>
 * @method void setUpgradeContent(string $UpgradeContent) 设置<p>内核版本升级内容说明</p>
 * @method string getRiskNotice() 获取<p>升级风险提示</p>
 * @method void setRiskNotice(string $RiskNotice) 设置<p>升级风险提示</p>
 * @method integer getTaskId() 获取<p>待执行的预约升级任务 ID</p>
 * @method void setTaskId(integer $TaskId) 设置<p>待执行的预约升级任务 ID</p>
 * @method string getExecuteTime() 获取<p>预约升级时间，格式为 YYYY-MM-DD HH:mm:ss</p>
 * @method void setExecuteTime(string $ExecuteTime) 设置<p>预约升级时间，格式为 YYYY-MM-DD HH:mm:ss</p>
 */
class KernelUpgradeInfo extends AbstractModel
{
    /**
     * @var string <p>目标内核版本号</p>
     */
    public $TargetVersion;

    /**
     * @var string <p>目标内核完整构建版本号</p>
     */
    public $TargetBuildVersion;

    /**
     * @var string <p>内核版本升级内容说明</p>
     */
    public $UpgradeContent;

    /**
     * @var string <p>升级风险提示</p>
     */
    public $RiskNotice;

    /**
     * @var integer <p>待执行的预约升级任务 ID</p>
     */
    public $TaskId;

    /**
     * @var string <p>预约升级时间，格式为 YYYY-MM-DD HH:mm:ss</p>
     */
    public $ExecuteTime;

    /**
     * @param string $TargetVersion <p>目标内核版本号</p>
     * @param string $TargetBuildVersion <p>目标内核完整构建版本号</p>
     * @param string $UpgradeContent <p>内核版本升级内容说明</p>
     * @param string $RiskNotice <p>升级风险提示</p>
     * @param integer $TaskId <p>待执行的预约升级任务 ID</p>
     * @param string $ExecuteTime <p>预约升级时间，格式为 YYYY-MM-DD HH:mm:ss</p>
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
        if (array_key_exists("TargetVersion",$param) and $param["TargetVersion"] !== null) {
            $this->TargetVersion = $param["TargetVersion"];
        }

        if (array_key_exists("TargetBuildVersion",$param) and $param["TargetBuildVersion"] !== null) {
            $this->TargetBuildVersion = $param["TargetBuildVersion"];
        }

        if (array_key_exists("UpgradeContent",$param) and $param["UpgradeContent"] !== null) {
            $this->UpgradeContent = $param["UpgradeContent"];
        }

        if (array_key_exists("RiskNotice",$param) and $param["RiskNotice"] !== null) {
            $this->RiskNotice = $param["RiskNotice"];
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("ExecuteTime",$param) and $param["ExecuteTime"] !== null) {
            $this->ExecuteTime = $param["ExecuteTime"];
        }
    }
}
