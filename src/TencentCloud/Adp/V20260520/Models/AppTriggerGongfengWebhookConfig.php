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
 * 工蜂 Webhook 来源配置。
 *
 * @method array getEventList() 获取<p>监听的工蜂事件标识，原值传递，1 至 20 个，如 push、merge_request。</p>
 * @method void setEventList(array $EventList) 设置<p>监听的工蜂事件标识，原值传递，1 至 20 个，如 push、merge_request。</p>
 * @method string getProjectId() 获取<p>工蜂项目 ID 或项目路径，不能为空。</p>
 * @method void setProjectId(string $ProjectId) 设置<p>工蜂项目 ID 或项目路径，不能为空。</p>
 * @method array getBranchRuleList() 获取<p>分支规则列表，最多 20 个；空表示全部分支。</p>
 * @method void setBranchRuleList(array $BranchRuleList) 设置<p>分支规则列表，最多 20 个；空表示全部分支。</p>
 * @method array getMRActionList() 获取<p>合并请求动作标识，最多 20 个；监听 merge_request 时必填，如 open、merge。</p>
 * @method void setMRActionList(array $MRActionList) 设置<p>合并请求动作标识，最多 20 个；监听 merge_request 时必填，如 open、merge。</p>
 * @method string getProjectName() 获取<p>项目名称</p>
 * @method void setProjectName(string $ProjectName) 设置<p>项目名称</p>
 */
class AppTriggerGongfengWebhookConfig extends AbstractModel
{
    /**
     * @var array <p>监听的工蜂事件标识，原值传递，1 至 20 个，如 push、merge_request。</p>
     */
    public $EventList;

    /**
     * @var string <p>工蜂项目 ID 或项目路径，不能为空。</p>
     */
    public $ProjectId;

    /**
     * @var array <p>分支规则列表，最多 20 个；空表示全部分支。</p>
     */
    public $BranchRuleList;

    /**
     * @var array <p>合并请求动作标识，最多 20 个；监听 merge_request 时必填，如 open、merge。</p>
     */
    public $MRActionList;

    /**
     * @var string <p>项目名称</p>
     */
    public $ProjectName;

    /**
     * @param array $EventList <p>监听的工蜂事件标识，原值传递，1 至 20 个，如 push、merge_request。</p>
     * @param string $ProjectId <p>工蜂项目 ID 或项目路径，不能为空。</p>
     * @param array $BranchRuleList <p>分支规则列表，最多 20 个；空表示全部分支。</p>
     * @param array $MRActionList <p>合并请求动作标识，最多 20 个；监听 merge_request 时必填，如 open、merge。</p>
     * @param string $ProjectName <p>项目名称</p>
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
        if (array_key_exists("EventList",$param) and $param["EventList"] !== null) {
            $this->EventList = $param["EventList"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("BranchRuleList",$param) and $param["BranchRuleList"] !== null) {
            $this->BranchRuleList = $param["BranchRuleList"];
        }

        if (array_key_exists("MRActionList",$param) and $param["MRActionList"] !== null) {
            $this->MRActionList = $param["MRActionList"];
        }

        if (array_key_exists("ProjectName",$param) and $param["ProjectName"] !== null) {
            $this->ProjectName = $param["ProjectName"];
        }
    }
}
