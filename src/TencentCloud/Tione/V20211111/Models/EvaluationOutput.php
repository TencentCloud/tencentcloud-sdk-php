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
 * 大模型评测输出配置
 *
 * @method string getType() 获取<p>输出配置的类型，例如<br>&quot;&quot;: CFS<br>&quot;PUBLIC_DATA_SOURCE&quot;: 数据源<br>&quot;GOOSEFSX&quot;: GooseFSx<br>&quot;COS&quot;: COS</p>
 * @method void setType(string $Type) 设置<p>输出配置的类型，例如<br>&quot;&quot;: CFS<br>&quot;PUBLIC_DATA_SOURCE&quot;: 数据源<br>&quot;GOOSEFSX&quot;: GooseFSx<br>&quot;COS&quot;: COS</p>
 * @method string getId() 获取<p>相关输出底层配置的ID</p>
 * @method void setId(string $Id) 设置<p>相关输出底层配置的ID</p>
 * @method string getPath() 获取<p>相关输出底层配置的路径</p>
 * @method void setPath(string $Path) 设置<p>相关输出底层配置的路径</p>
 * @method CosPathInfo getCosPathInfo() 获取<p>当Type填COS时，填写本字段</p>
 * @method void setCosPathInfo(CosPathInfo $CosPathInfo) 设置<p>当Type填COS时，填写本字段</p>
 * @method GooseFS getGooseFSSource() 获取<p>GooseFS配置</p>
 * @method void setGooseFSSource(GooseFS $GooseFSSource) 设置<p>GooseFS配置</p>
 * @method GooseFSx getGooseFSx() 获取GooseFSx 配置
 * @method void setGooseFSx(GooseFSx $GooseFSx) 设置GooseFSx 配置
 * @method string getGooseFSxClientClusterId() 获取GooseFSx 客户端集群 ID，输出到公有数据源且底层为 GooseFSx 时填写
 * @method void setGooseFSxClientClusterId(string $GooseFSxClientClusterId) 设置GooseFSx 客户端集群 ID，输出到公有数据源且底层为 GooseFSx 时填写
 */
class EvaluationOutput extends AbstractModel
{
    /**
     * @var string <p>输出配置的类型，例如<br>&quot;&quot;: CFS<br>&quot;PUBLIC_DATA_SOURCE&quot;: 数据源<br>&quot;GOOSEFSX&quot;: GooseFSx<br>&quot;COS&quot;: COS</p>
     */
    public $Type;

    /**
     * @var string <p>相关输出底层配置的ID</p>
     */
    public $Id;

    /**
     * @var string <p>相关输出底层配置的路径</p>
     */
    public $Path;

    /**
     * @var CosPathInfo <p>当Type填COS时，填写本字段</p>
     */
    public $CosPathInfo;

    /**
     * @var GooseFS <p>GooseFS配置</p>
     */
    public $GooseFSSource;

    /**
     * @var GooseFSx GooseFSx 配置
     */
    public $GooseFSx;

    /**
     * @var string GooseFSx 客户端集群 ID，输出到公有数据源且底层为 GooseFSx 时填写
     */
    public $GooseFSxClientClusterId;

    /**
     * @param string $Type <p>输出配置的类型，例如<br>&quot;&quot;: CFS<br>&quot;PUBLIC_DATA_SOURCE&quot;: 数据源<br>&quot;GOOSEFSX&quot;: GooseFSx<br>&quot;COS&quot;: COS</p>
     * @param string $Id <p>相关输出底层配置的ID</p>
     * @param string $Path <p>相关输出底层配置的路径</p>
     * @param CosPathInfo $CosPathInfo <p>当Type填COS时，填写本字段</p>
     * @param GooseFS $GooseFSSource <p>GooseFS配置</p>
     * @param GooseFSx $GooseFSx GooseFSx 配置
     * @param string $GooseFSxClientClusterId GooseFSx 客户端集群 ID，输出到公有数据源且底层为 GooseFSx 时填写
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("CosPathInfo",$param) and $param["CosPathInfo"] !== null) {
            $this->CosPathInfo = new CosPathInfo();
            $this->CosPathInfo->deserialize($param["CosPathInfo"]);
        }

        if (array_key_exists("GooseFSSource",$param) and $param["GooseFSSource"] !== null) {
            $this->GooseFSSource = new GooseFS();
            $this->GooseFSSource->deserialize($param["GooseFSSource"]);
        }

        if (array_key_exists("GooseFSx",$param) and $param["GooseFSx"] !== null) {
            $this->GooseFSx = new GooseFSx();
            $this->GooseFSx->deserialize($param["GooseFSx"]);
        }

        if (array_key_exists("GooseFSxClientClusterId",$param) and $param["GooseFSxClientClusterId"] !== null) {
            $this->GooseFSxClientClusterId = $param["GooseFSxClientClusterId"];
        }
    }
}
