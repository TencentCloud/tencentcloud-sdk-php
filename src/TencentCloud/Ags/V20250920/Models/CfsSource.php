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
 * CFS 存储源配置
 *
 * @method string getFileSystemId() 获取CFS 文件系统 ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFileSystemId(string $FileSystemId) 设置CFS 文件系统 ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPath() 获取已固化的 CFS 路径，不包含模板变量
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPath(string $Path) 设置已固化的 CFS 路径，不包含模板变量
注意：此字段可能返回 null，表示取不到有效值。
 */
class CfsSource extends AbstractModel
{
    /**
     * @var string CFS 文件系统 ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FileSystemId;

    /**
     * @var string 已固化的 CFS 路径，不包含模板变量
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Path;

    /**
     * @param string $FileSystemId CFS 文件系统 ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Path 已固化的 CFS 路径，不包含模板变量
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

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }
    }
}
