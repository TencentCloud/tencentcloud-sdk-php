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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CFS 存储模板；PathPattern 表达派生规则
 *
 * @method string getFileSystemId() 获取<p>CFS 或 Agent CFS 文件系统 ID。</p><p>参数格式：以 cfs- 开头。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFileSystemId(string $FileSystemId) 设置<p>CFS 或 Agent CFS 文件系统 ID。</p><p>参数格式：以 cfs- 开头。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPathPattern() 获取<p>CFS 文件系统内的路径模板。</p><p>参数格式：支持 ${reuse_key} 变量，派生时替换为实际复用键。</p><p>入参限制：新建存储模板时必须包含 ${reuse_key}。</p><p>历史固定路径模板仍兼容。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPathPattern(string $PathPattern) 设置<p>CFS 文件系统内的路径模板。</p><p>参数格式：支持 ${reuse_key} 变量，派生时替换为实际复用键。</p><p>入参限制：新建存储模板时必须包含 ${reuse_key}。</p><p>历史固定路径模板仍兼容。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CfsSpec extends AbstractModel
{
    /**
     * @var string <p>CFS 或 Agent CFS 文件系统 ID。</p><p>参数格式：以 cfs- 开头。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FileSystemId;

    /**
     * @var string <p>CFS 文件系统内的路径模板。</p><p>参数格式：支持 ${reuse_key} 变量，派生时替换为实际复用键。</p><p>入参限制：新建存储模板时必须包含 ${reuse_key}。</p><p>历史固定路径模板仍兼容。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PathPattern;

    /**
     * @param string $FileSystemId <p>CFS 或 Agent CFS 文件系统 ID。</p><p>参数格式：以 cfs- 开头。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $PathPattern <p>CFS 文件系统内的路径模板。</p><p>参数格式：支持 ${reuse_key} 变量，派生时替换为实际复用键。</p><p>入参限制：新建存储模板时必须包含 ${reuse_key}。</p><p>历史固定路径模板仍兼容。</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("FileSystemId",$param) and $param["FileSystemId"] !== null) {
            $this->FileSystemId = $param["FileSystemId"];
        }

        if (array_key_exists("PathPattern",$param) and $param["PathPattern"] !== null) {
            $this->PathPattern = $param["PathPattern"];
        }
    }
}
