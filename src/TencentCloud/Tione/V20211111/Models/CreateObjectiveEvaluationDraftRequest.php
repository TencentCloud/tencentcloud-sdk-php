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
 * CreateObjectiveEvaluationDraft请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method string getTaskId() 获取任务ID（如果是基于已创建的草稿进行编辑，保存时需要填写TaskId）
 * @method void setTaskId(string $TaskId) 设置任务ID（如果是基于已创建的草稿进行编辑，保存时需要填写TaskId）
 * @method string getName() 获取用户创建草稿时需要提供名称，以重名校验
 * @method void setName(string $Name) 设置用户创建草稿时需要提供名称，以重名校验
 * @method string getContent() 获取草稿内容，完全由前端解析、控制的字符串，后端不作修改
 * @method void setContent(string $Content) 设置草稿内容，完全由前端解析、控制的字符串，后端不作修改
 * @method array getTags() 获取标签
 * @method void setTags(array $Tags) 设置标签
 */
class CreateObjectiveEvaluationDraftRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var string 任务ID（如果是基于已创建的草稿进行编辑，保存时需要填写TaskId）
     */
    public $TaskId;

    /**
     * @var string 用户创建草稿时需要提供名称，以重名校验
     */
    public $Name;

    /**
     * @var string 草稿内容，完全由前端解析、控制的字符串，后端不作修改
     */
    public $Content;

    /**
     * @var array 标签
     */
    public $Tags;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param string $TaskId 任务ID（如果是基于已创建的草稿进行编辑，保存时需要填写TaskId）
     * @param string $Name 用户创建草稿时需要提供名称，以重名校验
     * @param string $Content 草稿内容，完全由前端解析、控制的字符串，后端不作修改
     * @param array $Tags 标签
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
        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
