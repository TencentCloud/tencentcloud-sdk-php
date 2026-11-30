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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 容器逃逸白名单规则（ContentType=container_escape）：进程路径 + 进程命令行，命令行必填，仅支持放行
 *
 * @method string getProcessPath() 获取<p>进程路径（正则，可选）</p>
 * @method void setProcessPath(string $ProcessPath) 设置<p>进程路径（正则，可选）</p>
 * @method string getCmdLine() 获取<p>进程命令行（正则，必填）</p>
 * @method void setCmdLine(string $CmdLine) 设置<p>进程命令行（正则，必填）</p>
 */
class RuleContentContainerEscape extends AbstractModel
{
    /**
     * @var string <p>进程路径（正则，可选）</p>
     */
    public $ProcessPath;

    /**
     * @var string <p>进程命令行（正则，必填）</p>
     */
    public $CmdLine;

    /**
     * @param string $ProcessPath <p>进程路径（正则，可选）</p>
     * @param string $CmdLine <p>进程命令行（正则，必填）</p>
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
        if (array_key_exists("ProcessPath",$param) and $param["ProcessPath"] !== null) {
            $this->ProcessPath = $param["ProcessPath"];
        }

        if (array_key_exists("CmdLine",$param) and $param["CmdLine"] !== null) {
            $this->CmdLine = $param["CmdLine"];
        }
    }
}
