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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteAnalysisSpace请求参数结构体
 *
 * @method string getAnalysisSpaceId() 获取<p>分析空间唯一标识。可通过 CreateAnalysisSpace 的返回值、ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) 设置<p>分析空间唯一标识。可通过 CreateAnalysisSpace 的返回值、ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
 * @method string getWorkspaceId() 获取<p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
 */
class DeleteAnalysisSpaceRequest extends AbstractModel
{
    /**
     * @var string <p>分析空间唯一标识。可通过 CreateAnalysisSpace 的返回值、ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
     */
    public $WorkspaceId;

    /**
     * @param string $AnalysisSpaceId <p>分析空间唯一标识。可通过 CreateAnalysisSpace 的返回值、ListAnalysisSpaces 列表项或 GetAnalysisSpace 返回值获取。</p>
     * @param string $WorkspaceId <p>工作空间 ID。可从当前 DataBuddy 工作空间上下文获取。</p>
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
        if (array_key_exists("AnalysisSpaceId",$param) and $param["AnalysisSpaceId"] !== null) {
            $this->AnalysisSpaceId = $param["AnalysisSpaceId"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }
    }
}
