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
 * CreateAgentWhiteModelTask请求参数结构体
 *
 * @method string getModel() 获取<p>模型档位</p><p>枚举值：</p><ul><li>PRO： 极致质量</li><li>FLASH： 均衡主力</li><li>LITE： 快速草稿</li></ul>
 * @method void setModel(string $Model) 设置<p>模型档位</p><p>枚举值：</p><ul><li>PRO： 极致质量</li><li>FLASH： 均衡主力</li><li>LITE： 快速草稿</li></ul>
 * @method array getContent() 获取<p>输入内容片段（至少一项）</p>
 * @method void setContent(array $Content) 设置<p>输入内容片段（至少一项）</p>
 * @method string getPreviousTaskId() 获取<p>续写所基于的前一个任务 ID；空表示新建。</p>
 * @method void setPreviousTaskId(string $PreviousTaskId) 设置<p>续写所基于的前一个任务 ID；空表示新建。</p>
 * @method string getAspectRatio() 获取<p>画面宽高比，形如 &quot;16:9&quot;， “4:3”， “1:1”；可空。</p>
 * @method void setAspectRatio(string $AspectRatio) 设置<p>画面宽高比，形如 &quot;16:9&quot;， “4:3”， “1:1”；可空。</p>
 */
class CreateAgentWhiteModelTaskRequest extends AbstractModel
{
    /**
     * @var string <p>模型档位</p><p>枚举值：</p><ul><li>PRO： 极致质量</li><li>FLASH： 均衡主力</li><li>LITE： 快速草稿</li></ul>
     */
    public $Model;

    /**
     * @var array <p>输入内容片段（至少一项）</p>
     */
    public $Content;

    /**
     * @var string <p>续写所基于的前一个任务 ID；空表示新建。</p>
     */
    public $PreviousTaskId;

    /**
     * @var string <p>画面宽高比，形如 &quot;16:9&quot;， “4:3”， “1:1”；可空。</p>
     */
    public $AspectRatio;

    /**
     * @param string $Model <p>模型档位</p><p>枚举值：</p><ul><li>PRO： 极致质量</li><li>FLASH： 均衡主力</li><li>LITE： 快速草稿</li></ul>
     * @param array $Content <p>输入内容片段（至少一项）</p>
     * @param string $PreviousTaskId <p>续写所基于的前一个任务 ID；空表示新建。</p>
     * @param string $AspectRatio <p>画面宽高比，形如 &quot;16:9&quot;， “4:3”， “1:1”；可空。</p>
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
        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = [];
            foreach ($param["Content"] as $key => $value){
                $obj = new WhiteModelContent();
                $obj->deserialize($value);
                array_push($this->Content, $obj);
            }
        }

        if (array_key_exists("PreviousTaskId",$param) and $param["PreviousTaskId"] !== null) {
            $this->PreviousTaskId = $param["PreviousTaskId"];
        }

        if (array_key_exists("AspectRatio",$param) and $param["AspectRatio"] !== null) {
            $this->AspectRatio = $param["AspectRatio"];
        }
    }
}
