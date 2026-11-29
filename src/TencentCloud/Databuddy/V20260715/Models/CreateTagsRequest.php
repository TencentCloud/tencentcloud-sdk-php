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
 * CreateTags请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间ID（必填）</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID（必填）</p>
 * @method array getTags() 获取<p>要创建的标签列表（必填）</p>
 * @method void setTags(array $Tags) 设置<p>要创建的标签列表（必填）</p>
 * @method string getSource() 获取<p>请求来源（可选，内部标识，外部调用无需填写）</p>
 * @method void setSource(string $Source) 设置<p>请求来源（可选，内部标识，外部调用无需填写）</p>
 * @method boolean getShared() 获取<p>是否为租户共享标签（可选，默认false）；true=跨工作空间共享，false=当前工作空间私有</p>
 * @method void setShared(boolean $Shared) 设置<p>是否为租户共享标签（可选，默认false）；true=跨工作空间共享，false=当前工作空间私有</p>
 */
class CreateTagsRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间ID（必填）</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>要创建的标签列表（必填）</p>
     */
    public $Tags;

    /**
     * @var string <p>请求来源（可选，内部标识，外部调用无需填写）</p>
     */
    public $Source;

    /**
     * @var boolean <p>是否为租户共享标签（可选，默认false）；true=跨工作空间共享，false=当前工作空间私有</p>
     */
    public $Shared;

    /**
     * @param string $WorkspaceId <p>工作空间ID（必填）</p>
     * @param array $Tags <p>要创建的标签列表（必填）</p>
     * @param string $Source <p>请求来源（可选，内部标识，外部调用无需填写）</p>
     * @param boolean $Shared <p>是否为租户共享标签（可选，默认false）；true=跨工作空间共享，false=当前工作空间私有</p>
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

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new CreateTagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("Shared",$param) and $param["Shared"] !== null) {
            $this->Shared = $param["Shared"];
        }
    }
}
