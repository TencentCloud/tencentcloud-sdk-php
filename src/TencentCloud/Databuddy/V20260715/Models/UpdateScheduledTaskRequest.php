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
 * UpdateScheduledTask请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间 ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间 ID</p>
 * @method string getScheduledTaskId() 获取<p>定时任务唯一标识</p>
 * @method void setScheduledTaskId(string $ScheduledTaskId) 设置<p>定时任务唯一标识</p>
 * @method array getFiles() 获取<p>本次编辑新上传的文件列表，在 Prompt 中通过占位符 [file:FileId/Name] 引用；只需传本次新增的文件，历史文件已在沙箱中无需重传。</p>
 * @method void setFiles(array $Files) 设置<p>本次编辑新上传的文件列表，在 Prompt 中通过占位符 [file:FileId/Name] 引用；只需传本次新增的文件，历史文件已在沙箱中无需重传。</p>
 */
class UpdateScheduledTaskRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间 ID</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>定时任务唯一标识</p>
     */
    public $ScheduledTaskId;

    /**
     * @var array <p>本次编辑新上传的文件列表，在 Prompt 中通过占位符 [file:FileId/Name] 引用；只需传本次新增的文件，历史文件已在沙箱中无需重传。</p>
     */
    public $Files;

    /**
     * @param string $WorkspaceId <p>工作空间 ID</p>
     * @param string $ScheduledTaskId <p>定时任务唯一标识</p>
     * @param array $Files <p>本次编辑新上传的文件列表，在 Prompt 中通过占位符 [file:FileId/Name] 引用；只需传本次新增的文件，历史文件已在沙箱中无需重传。</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("ScheduledTaskId",$param) and $param["ScheduledTaskId"] !== null) {
            $this->ScheduledTaskId = $param["ScheduledTaskId"];
        }

        if (array_key_exists("Files",$param) and $param["Files"] !== null) {
            $this->Files = [];
            foreach ($param["Files"] as $key => $value){
                $obj = new ScheduledTaskFile();
                $obj->deserialize($value);
                array_push($this->Files, $obj);
            }
        }
    }
}
