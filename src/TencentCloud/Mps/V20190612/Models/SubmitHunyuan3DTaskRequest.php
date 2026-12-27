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
 * SubmitHunyuan3DTask请求参数结构体
 *
 * @method string getModelVersion() 获取<p>指定模型版本号，决定按意图路由到的下游模型。未传时默认 3.1。</p><p>枚举值：</p><ul><li>3.1： 混元 v3.1 系列（兼容旧请求）</li><li>3.6： 混元 v3.6 旗舰版，支持 1000 至 2000000 面，纹理支持 2k/4k/8k（默认 4k）</li><li>3.6-flash： 混元 v3.6 极速版，支持 1000 至 2000000 面，纹理支持 2k/4k（默认 2k），生成速度约为旗舰版 1/3</li></ul><p>兼容带 v 前缀的写法（如 v3.6-flash）。</p>
 * @method void setModelVersion(string $ModelVersion) 设置<p>指定模型版本号，决定按意图路由到的下游模型。未传时默认 3.1。</p><p>枚举值：</p><ul><li>3.1： 混元 v3.1 系列（兼容旧请求）</li><li>3.6： 混元 v3.6 旗舰版，支持 1000 至 2000000 面，纹理支持 2k/4k/8k（默认 4k）</li><li>3.6-flash： 混元 v3.6 极速版，支持 1000 至 2000000 面，纹理支持 2k/4k（默认 2k），生成速度约为旗舰版 1/3</li></ul><p>兼容带 v 前缀的写法（如 v3.6-flash）。</p>
 * @method string getPrompt() 获取<p>文生 3D 的提示词。输入维度为 Prompt 时必填，适用于 text2gen（GenerateType 为 Normal 或未传）与 text2geometry（GenerateType=Geometry）场景；建议单次聚焦单一主体。</p>
 * @method void setPrompt(string $Prompt) 设置<p>文生 3D 的提示词。输入维度为 Prompt 时必填，适用于 text2gen（GenerateType 为 Normal 或未传）与 text2geometry（GenerateType=Geometry）场景；建议单次聚焦单一主体。</p>
 * @method string getImageUrl() 获取<p>图生 3D 的参考图片 URL（http/https）。适用于 image2gen / image2geometry，以及配合 MeshUrl 的 image2texture（图生纹理）。支持 jpeg / jpg / png / webp，要求分辨率大于 128x128、大小小于 10MB。不支持 Base64；与 Prompt 同时传入时按 ImageUrl 处理，与 MultiViewImages 同时传入时以 MultiViewImages 为准。</p>
 * @method void setImageUrl(string $ImageUrl) 设置<p>图生 3D 的参考图片 URL（http/https）。适用于 image2gen / image2geometry，以及配合 MeshUrl 的 image2texture（图生纹理）。支持 jpeg / jpg / png / webp，要求分辨率大于 128x128、大小小于 10MB。不支持 Base64；与 Prompt 同时传入时按 ImageUrl 处理，与 MultiViewImages 同时传入时以 MultiViewImages 为准。</p>
 * @method array getMultiViewImages() 获取<p>多视角图生 3D 的视角图片数组。适用于 views2gen / views2geometry / views2texture。数量要求 2 至 8 张，必须包含 front 视角，且除 front 外至少提供 1 个其他视角；同一 ViewType 不允许重复；每项必须提供 ViewImageUrl。图片要求同 ImageUrl：jpeg / jpg / png / webp，分辨率大于 128x128，大小小于 10MB。与 ImageUrl 同时传入时以 MultiViewImages 为准。</p>
 * @method void setMultiViewImages(array $MultiViewImages) 设置<p>多视角图生 3D 的视角图片数组。适用于 views2gen / views2geometry / views2texture。数量要求 2 至 8 张，必须包含 front 视角，且除 front 外至少提供 1 个其他视角；同一 ViewType 不允许重复；每项必须提供 ViewImageUrl。图片要求同 ImageUrl：jpeg / jpg / png / webp，分辨率大于 128x128，大小小于 10MB。与 ImageUrl 同时传入时以 MultiViewImages 为准。</p>
 * @method string getGenerateType() 获取<p>生成类型，默认 Normal。与输入维度组合路由到下游模型：</p><ul><li>Normal： 生成完整 3D 资产（几何 + 纹理）；Prompt 对应 text2gen，ImageUrl 对应 image2gen，MultiViewImages 对应 views2gen</li><li>Geometry： 只生成几何体（无纹理）；Prompt 对应 text2geometry，ImageUrl 对应 image2geometry，MultiViewImages 对应 views2geometry</li><li>Texture： 只生成纹理，需同时提供 MeshUrl；ImageUrl 对应 image2texture，MultiViewImages 对应 views2texture</li></ul><p>传了 MeshUrl 时最终生效值强制为 Texture。网关仅校验该字段枚举，传入 Normal / Geometry / Texture 之外的值返回 InvalidParameter.InvalidGenerateType。</p>
 * @method void setGenerateType(string $GenerateType) 设置<p>生成类型，默认 Normal。与输入维度组合路由到下游模型：</p><ul><li>Normal： 生成完整 3D 资产（几何 + 纹理）；Prompt 对应 text2gen，ImageUrl 对应 image2gen，MultiViewImages 对应 views2gen</li><li>Geometry： 只生成几何体（无纹理）；Prompt 对应 text2geometry，ImageUrl 对应 image2geometry，MultiViewImages 对应 views2geometry</li><li>Texture： 只生成纹理，需同时提供 MeshUrl；ImageUrl 对应 image2texture，MultiViewImages 对应 views2texture</li></ul><p>传了 MeshUrl 时最终生效值强制为 Texture。网关仅校验该字段枚举，传入 Normal / Geometry / Texture 之外的值返回 InvalidParameter.InvalidGenerateType。</p>
 * @method string getMeshUrl() 获取<p>已有 3D 模型的 URL，仅支持 .glb / .obj 后缀；其他后缀不会下发。</p><p>传了 MeshUrl 后最终生效 GenerateType 强制为 Texture，并需同时提供 ImageUrl（路由到 image2texture）或 MultiViewImages（路由到 views2texture）。</p>
 * @method void setMeshUrl(string $MeshUrl) 设置<p>已有 3D 模型的 URL，仅支持 .glb / .obj 后缀；其他后缀不会下发。</p><p>传了 MeshUrl 后最终生效 GenerateType 强制为 Texture，并需同时提供 ImageUrl（路由到 image2texture）或 MultiViewImages（路由到 views2texture）。</p>
 * @method boolean getEnablePBR() 获取<p>是否输出 PBR 材质（基于物理的渲染）。默认 false。适用于 Normal（gen）与 Texture 场景；Geometry 场景不涉及纹理。</p>
 * @method void setEnablePBR(boolean $EnablePBR) 设置<p>是否输出 PBR 材质（基于物理的渲染）。默认 false。适用于 Normal（gen）与 Texture 场景；Geometry 场景不涉及纹理。</p>
 * @method integer getFaceCount() 获取<p>生成的目标面数（建议值）。仅 Normal / Geometry 场景生效，Texture 场景忽略。配合 FaceStrictMode=true 可按目标面数强制生成。</p><p>取值范围与默认值随 ModelVersion 不同：</p><ul><li>3.1： 取值范围 [3000, 1500000]，默认 500000</li><li>3.6 / 3.6-flash： 取值范围 [1000, 2000000]，默认 2000000</li></ul><p>Query 回显该字段时，未传按 500000 回显。</p>
 * @method void setFaceCount(integer $FaceCount) 设置<p>生成的目标面数（建议值）。仅 Normal / Geometry 场景生效，Texture 场景忽略。配合 FaceStrictMode=true 可按目标面数强制生成。</p><p>取值范围与默认值随 ModelVersion 不同：</p><ul><li>3.1： 取值范围 [3000, 1500000]，默认 500000</li><li>3.6 / 3.6-flash： 取值范围 [1000, 2000000]，默认 2000000</li></ul><p>Query 回显该字段时，未传按 500000 回显。</p>
 * @method boolean getKeepUV() 获取<p>是否保留已有模型的 UV 展开。默认 false。仅 Texture 场景（配合 MeshUrl，image2texture / views2texture）支持。</p>
 * @method void setKeepUV(boolean $KeepUV) 设置<p>是否保留已有模型的 UV 展开。默认 false。仅 Texture 场景（配合 MeshUrl，image2texture / views2texture）支持。</p>
 * @method string getResultFormat() 获取<p>除默认返回的 OBJ / GLB 外附加输出的格式。当前仅支持 FBX（映射下游 enable_fbx_url=true），其他值不会下发。仅 Normal（gen）模型支持；Geometry / Texture 场景不生效。</p>
 * @method void setResultFormat(string $ResultFormat) 设置<p>除默认返回的 OBJ / GLB 外附加输出的格式。当前仅支持 FBX（映射下游 enable_fbx_url=true），其他值不会下发。仅 Normal（gen）模型支持；Geometry / Texture 场景不生效。</p>
 * @method integer getSeed() 获取<p>随机种子，取值范围 [1, 4294967295]；传 0 或不传时随机。适用于 Normal / Geometry 场景；Texture 场景不生效。</p>
 * @method void setSeed(integer $Seed) 设置<p>随机种子，取值范围 [1, 4294967295]；传 0 或不传时随机。适用于 Normal / Geometry 场景；Texture 场景不生效。</p>
 * @method string getStyle() 获取<p>文生 3D 的纹理风格，默认空串（不带风格）。可选值：qinghuaci、china_style、sculpture、cartoon、cyberpunk。仅文生场景（text2gen / text2geometry）生效。</p>
 * @method void setStyle(string $Style) 设置<p>文生 3D 的纹理风格，默认空串（不带风格）。可选值：qinghuaci、china_style、sculpture、cartoon、cyberpunk。仅文生场景（text2gen / text2geometry）生效。</p>
 * @method boolean getFaceStrictMode() 获取<p>是否按 FaceCount 强制生成面数：true 严格按目标面数生成，false 由模型按几何误差调整面数。默认 false。适用于 3.6 / 3.6-flash 的 Normal（gen）与 Geometry 场景；3.1 与 Texture 场景不生效。</p>
 * @method void setFaceStrictMode(boolean $FaceStrictMode) 设置<p>是否按 FaceCount 强制生成面数：true 严格按目标面数生成，false 由模型按几何误差调整面数。默认 false。适用于 3.6 / 3.6-flash 的 Normal（gen）与 Geometry 场景；3.1 与 Texture 场景不生效。</p>
 * @method boolean getSeamLess() 获取<p>纹理贴图偏好：true 优先减少接缝，false 优先保留细节。默认 false。适用于 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景；Geometry 场景不生效。</p>
 * @method void setSeamLess(boolean $SeamLess) 设置<p>纹理贴图偏好：true 优先减少接缝，false 优先保留细节。默认 false。适用于 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景；Geometry 场景不生效。</p>
 * @method string getTexRes() 获取<p>纹理贴图分辨率。可选值：2k、4k、8k。</p><ul><li>3.6： 支持 2k / 4k / 8k，默认 4k</li><li>3.6-flash： 支持 2k / 4k，默认 2k（不支持 8k）</li></ul><p>仅 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景支持；Geometry 场景不生效。</p>
 * @method void setTexRes(string $TexRes) 设置<p>纹理贴图分辨率。可选值：2k、4k、8k。</p><ul><li>3.6： 支持 2k / 4k / 8k，默认 4k</li><li>3.6-flash： 支持 2k / 4k，默认 2k（不支持 8k）</li></ul><p>仅 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景支持；Geometry 场景不生效。</p>
 * @method string getTexFmt() 获取<p>纹理贴图格式。可选值：png、jpeg、jpg、webp。默认 jpeg。仅 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景支持；Geometry 场景不生效。</p>
 * @method void setTexFmt(string $TexFmt) 设置<p>纹理贴图格式。可选值：png、jpeg、jpg、webp。默认 jpeg。仅 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景支持；Geometry 场景不生效。</p>
 * @method boolean getBakeLighting() 获取<p>是否将输入图中的光照效果烘焙到贴图：true 保留原图光影，false 去除光照生成固有色贴图。默认 false。仅 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景支持；Geometry 场景不生效。</p>
 * @method void setBakeLighting(boolean $BakeLighting) 设置<p>是否将输入图中的光照效果烘焙到贴图：true 保留原图光影，false 去除光照生成固有色贴图。默认 false。仅 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景支持；Geometry 场景不生效。</p>
 * @method float getAoStrength() 获取<p>AO（环境光遮蔽）强度，取值范围 [0, 1]，默认 0。支持范围：3.6 为 views2gen（Normal）与 views2texture；3.6-flash 为 text2gen / image2gen / views2gen（Normal）与 image2texture / views2texture。Geometry 及其他模型不生效。</p>
 * @method void setAoStrength(float $AoStrength) 设置<p>AO（环境光遮蔽）强度，取值范围 [0, 1]，默认 0。支持范围：3.6 为 views2gen（Normal）与 views2texture；3.6-flash 为 text2gen / image2gen / views2gen（Normal）与 image2texture / views2texture。Geometry 及其他模型不生效。</p>
 * @method boolean getAddRma() 获取<p>是否额外输出 RMA 贴图。默认 false。仅 3.6 / 3.6-flash 的 image2texture / views2texture 支持；其他模型不生效。</p>
 * @method void setAddRma(boolean $AddRma) 设置<p>是否额外输出 RMA 贴图。默认 false。仅 3.6 / 3.6-flash 的 image2texture / views2texture 支持；其他模型不生效。</p>
 * @method string getFootnote() 获取<p>业务自定义水印内容，生成在图片右下角。去除换行与空格后最多 16 个字符。支持 3.6 / 3.6-flash 的 gen（Normal）、text2geometry 及 image2texture / views2texture；image2geometry / views2geometry 不支持。</p>
 * @method void setFootnote(string $Footnote) 设置<p>业务自定义水印内容，生成在图片右下角。去除换行与空格后最多 16 个字符。支持 3.6 / 3.6-flash 的 gen（Normal）、text2geometry 及 image2texture / views2texture；image2geometry / views2geometry 不支持。</p>
 * @method AigcStoreCosParam getStoreCosParam() 获取<p>客户自有 COS 存储桶转存参数。传入后 Query 返回的模型文件与预览图 URL 会转存到指定桶并改写为桶内 URL；不传则使用服务端默认桶转存。需提前创建并授权对应角色。</p>
 * @method void setStoreCosParam(AigcStoreCosParam $StoreCosParam) 设置<p>客户自有 COS 存储桶转存参数。传入后 Query 返回的模型文件与预览图 URL 会转存到指定桶并改写为桶内 URL；不传则使用服务端默认桶转存。需提前创建并授权对应角色。</p>
 */
class SubmitHunyuan3DTaskRequest extends AbstractModel
{
    /**
     * @var string <p>指定模型版本号，决定按意图路由到的下游模型。未传时默认 3.1。</p><p>枚举值：</p><ul><li>3.1： 混元 v3.1 系列（兼容旧请求）</li><li>3.6： 混元 v3.6 旗舰版，支持 1000 至 2000000 面，纹理支持 2k/4k/8k（默认 4k）</li><li>3.6-flash： 混元 v3.6 极速版，支持 1000 至 2000000 面，纹理支持 2k/4k（默认 2k），生成速度约为旗舰版 1/3</li></ul><p>兼容带 v 前缀的写法（如 v3.6-flash）。</p>
     */
    public $ModelVersion;

    /**
     * @var string <p>文生 3D 的提示词。输入维度为 Prompt 时必填，适用于 text2gen（GenerateType 为 Normal 或未传）与 text2geometry（GenerateType=Geometry）场景；建议单次聚焦单一主体。</p>
     */
    public $Prompt;

    /**
     * @var string <p>图生 3D 的参考图片 URL（http/https）。适用于 image2gen / image2geometry，以及配合 MeshUrl 的 image2texture（图生纹理）。支持 jpeg / jpg / png / webp，要求分辨率大于 128x128、大小小于 10MB。不支持 Base64；与 Prompt 同时传入时按 ImageUrl 处理，与 MultiViewImages 同时传入时以 MultiViewImages 为准。</p>
     */
    public $ImageUrl;

    /**
     * @var array <p>多视角图生 3D 的视角图片数组。适用于 views2gen / views2geometry / views2texture。数量要求 2 至 8 张，必须包含 front 视角，且除 front 外至少提供 1 个其他视角；同一 ViewType 不允许重复；每项必须提供 ViewImageUrl。图片要求同 ImageUrl：jpeg / jpg / png / webp，分辨率大于 128x128，大小小于 10MB。与 ImageUrl 同时传入时以 MultiViewImages 为准。</p>
     */
    public $MultiViewImages;

    /**
     * @var string <p>生成类型，默认 Normal。与输入维度组合路由到下游模型：</p><ul><li>Normal： 生成完整 3D 资产（几何 + 纹理）；Prompt 对应 text2gen，ImageUrl 对应 image2gen，MultiViewImages 对应 views2gen</li><li>Geometry： 只生成几何体（无纹理）；Prompt 对应 text2geometry，ImageUrl 对应 image2geometry，MultiViewImages 对应 views2geometry</li><li>Texture： 只生成纹理，需同时提供 MeshUrl；ImageUrl 对应 image2texture，MultiViewImages 对应 views2texture</li></ul><p>传了 MeshUrl 时最终生效值强制为 Texture。网关仅校验该字段枚举，传入 Normal / Geometry / Texture 之外的值返回 InvalidParameter.InvalidGenerateType。</p>
     */
    public $GenerateType;

    /**
     * @var string <p>已有 3D 模型的 URL，仅支持 .glb / .obj 后缀；其他后缀不会下发。</p><p>传了 MeshUrl 后最终生效 GenerateType 强制为 Texture，并需同时提供 ImageUrl（路由到 image2texture）或 MultiViewImages（路由到 views2texture）。</p>
     */
    public $MeshUrl;

    /**
     * @var boolean <p>是否输出 PBR 材质（基于物理的渲染）。默认 false。适用于 Normal（gen）与 Texture 场景；Geometry 场景不涉及纹理。</p>
     */
    public $EnablePBR;

    /**
     * @var integer <p>生成的目标面数（建议值）。仅 Normal / Geometry 场景生效，Texture 场景忽略。配合 FaceStrictMode=true 可按目标面数强制生成。</p><p>取值范围与默认值随 ModelVersion 不同：</p><ul><li>3.1： 取值范围 [3000, 1500000]，默认 500000</li><li>3.6 / 3.6-flash： 取值范围 [1000, 2000000]，默认 2000000</li></ul><p>Query 回显该字段时，未传按 500000 回显。</p>
     */
    public $FaceCount;

    /**
     * @var boolean <p>是否保留已有模型的 UV 展开。默认 false。仅 Texture 场景（配合 MeshUrl，image2texture / views2texture）支持。</p>
     */
    public $KeepUV;

    /**
     * @var string <p>除默认返回的 OBJ / GLB 外附加输出的格式。当前仅支持 FBX（映射下游 enable_fbx_url=true），其他值不会下发。仅 Normal（gen）模型支持；Geometry / Texture 场景不生效。</p>
     */
    public $ResultFormat;

    /**
     * @var integer <p>随机种子，取值范围 [1, 4294967295]；传 0 或不传时随机。适用于 Normal / Geometry 场景；Texture 场景不生效。</p>
     */
    public $Seed;

    /**
     * @var string <p>文生 3D 的纹理风格，默认空串（不带风格）。可选值：qinghuaci、china_style、sculpture、cartoon、cyberpunk。仅文生场景（text2gen / text2geometry）生效。</p>
     */
    public $Style;

    /**
     * @var boolean <p>是否按 FaceCount 强制生成面数：true 严格按目标面数生成，false 由模型按几何误差调整面数。默认 false。适用于 3.6 / 3.6-flash 的 Normal（gen）与 Geometry 场景；3.1 与 Texture 场景不生效。</p>
     */
    public $FaceStrictMode;

    /**
     * @var boolean <p>纹理贴图偏好：true 优先减少接缝，false 优先保留细节。默认 false。适用于 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景；Geometry 场景不生效。</p>
     */
    public $SeamLess;

    /**
     * @var string <p>纹理贴图分辨率。可选值：2k、4k、8k。</p><ul><li>3.6： 支持 2k / 4k / 8k，默认 4k</li><li>3.6-flash： 支持 2k / 4k，默认 2k（不支持 8k）</li></ul><p>仅 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景支持；Geometry 场景不生效。</p>
     */
    public $TexRes;

    /**
     * @var string <p>纹理贴图格式。可选值：png、jpeg、jpg、webp。默认 jpeg。仅 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景支持；Geometry 场景不生效。</p>
     */
    public $TexFmt;

    /**
     * @var boolean <p>是否将输入图中的光照效果烘焙到贴图：true 保留原图光影，false 去除光照生成固有色贴图。默认 false。仅 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景支持；Geometry 场景不生效。</p>
     */
    public $BakeLighting;

    /**
     * @var float <p>AO（环境光遮蔽）强度，取值范围 [0, 1]，默认 0。支持范围：3.6 为 views2gen（Normal）与 views2texture；3.6-flash 为 text2gen / image2gen / views2gen（Normal）与 image2texture / views2texture。Geometry 及其他模型不生效。</p>
     */
    public $AoStrength;

    /**
     * @var boolean <p>是否额外输出 RMA 贴图。默认 false。仅 3.6 / 3.6-flash 的 image2texture / views2texture 支持；其他模型不生效。</p>
     */
    public $AddRma;

    /**
     * @var string <p>业务自定义水印内容，生成在图片右下角。去除换行与空格后最多 16 个字符。支持 3.6 / 3.6-flash 的 gen（Normal）、text2geometry 及 image2texture / views2texture；image2geometry / views2geometry 不支持。</p>
     */
    public $Footnote;

    /**
     * @var AigcStoreCosParam <p>客户自有 COS 存储桶转存参数。传入后 Query 返回的模型文件与预览图 URL 会转存到指定桶并改写为桶内 URL；不传则使用服务端默认桶转存。需提前创建并授权对应角色。</p>
     */
    public $StoreCosParam;

    /**
     * @param string $ModelVersion <p>指定模型版本号，决定按意图路由到的下游模型。未传时默认 3.1。</p><p>枚举值：</p><ul><li>3.1： 混元 v3.1 系列（兼容旧请求）</li><li>3.6： 混元 v3.6 旗舰版，支持 1000 至 2000000 面，纹理支持 2k/4k/8k（默认 4k）</li><li>3.6-flash： 混元 v3.6 极速版，支持 1000 至 2000000 面，纹理支持 2k/4k（默认 2k），生成速度约为旗舰版 1/3</li></ul><p>兼容带 v 前缀的写法（如 v3.6-flash）。</p>
     * @param string $Prompt <p>文生 3D 的提示词。输入维度为 Prompt 时必填，适用于 text2gen（GenerateType 为 Normal 或未传）与 text2geometry（GenerateType=Geometry）场景；建议单次聚焦单一主体。</p>
     * @param string $ImageUrl <p>图生 3D 的参考图片 URL（http/https）。适用于 image2gen / image2geometry，以及配合 MeshUrl 的 image2texture（图生纹理）。支持 jpeg / jpg / png / webp，要求分辨率大于 128x128、大小小于 10MB。不支持 Base64；与 Prompt 同时传入时按 ImageUrl 处理，与 MultiViewImages 同时传入时以 MultiViewImages 为准。</p>
     * @param array $MultiViewImages <p>多视角图生 3D 的视角图片数组。适用于 views2gen / views2geometry / views2texture。数量要求 2 至 8 张，必须包含 front 视角，且除 front 外至少提供 1 个其他视角；同一 ViewType 不允许重复；每项必须提供 ViewImageUrl。图片要求同 ImageUrl：jpeg / jpg / png / webp，分辨率大于 128x128，大小小于 10MB。与 ImageUrl 同时传入时以 MultiViewImages 为准。</p>
     * @param string $GenerateType <p>生成类型，默认 Normal。与输入维度组合路由到下游模型：</p><ul><li>Normal： 生成完整 3D 资产（几何 + 纹理）；Prompt 对应 text2gen，ImageUrl 对应 image2gen，MultiViewImages 对应 views2gen</li><li>Geometry： 只生成几何体（无纹理）；Prompt 对应 text2geometry，ImageUrl 对应 image2geometry，MultiViewImages 对应 views2geometry</li><li>Texture： 只生成纹理，需同时提供 MeshUrl；ImageUrl 对应 image2texture，MultiViewImages 对应 views2texture</li></ul><p>传了 MeshUrl 时最终生效值强制为 Texture。网关仅校验该字段枚举，传入 Normal / Geometry / Texture 之外的值返回 InvalidParameter.InvalidGenerateType。</p>
     * @param string $MeshUrl <p>已有 3D 模型的 URL，仅支持 .glb / .obj 后缀；其他后缀不会下发。</p><p>传了 MeshUrl 后最终生效 GenerateType 强制为 Texture，并需同时提供 ImageUrl（路由到 image2texture）或 MultiViewImages（路由到 views2texture）。</p>
     * @param boolean $EnablePBR <p>是否输出 PBR 材质（基于物理的渲染）。默认 false。适用于 Normal（gen）与 Texture 场景；Geometry 场景不涉及纹理。</p>
     * @param integer $FaceCount <p>生成的目标面数（建议值）。仅 Normal / Geometry 场景生效，Texture 场景忽略。配合 FaceStrictMode=true 可按目标面数强制生成。</p><p>取值范围与默认值随 ModelVersion 不同：</p><ul><li>3.1： 取值范围 [3000, 1500000]，默认 500000</li><li>3.6 / 3.6-flash： 取值范围 [1000, 2000000]，默认 2000000</li></ul><p>Query 回显该字段时，未传按 500000 回显。</p>
     * @param boolean $KeepUV <p>是否保留已有模型的 UV 展开。默认 false。仅 Texture 场景（配合 MeshUrl，image2texture / views2texture）支持。</p>
     * @param string $ResultFormat <p>除默认返回的 OBJ / GLB 外附加输出的格式。当前仅支持 FBX（映射下游 enable_fbx_url=true），其他值不会下发。仅 Normal（gen）模型支持；Geometry / Texture 场景不生效。</p>
     * @param integer $Seed <p>随机种子，取值范围 [1, 4294967295]；传 0 或不传时随机。适用于 Normal / Geometry 场景；Texture 场景不生效。</p>
     * @param string $Style <p>文生 3D 的纹理风格，默认空串（不带风格）。可选值：qinghuaci、china_style、sculpture、cartoon、cyberpunk。仅文生场景（text2gen / text2geometry）生效。</p>
     * @param boolean $FaceStrictMode <p>是否按 FaceCount 强制生成面数：true 严格按目标面数生成，false 由模型按几何误差调整面数。默认 false。适用于 3.6 / 3.6-flash 的 Normal（gen）与 Geometry 场景；3.1 与 Texture 场景不生效。</p>
     * @param boolean $SeamLess <p>纹理贴图偏好：true 优先减少接缝，false 优先保留细节。默认 false。适用于 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景；Geometry 场景不生效。</p>
     * @param string $TexRes <p>纹理贴图分辨率。可选值：2k、4k、8k。</p><ul><li>3.6： 支持 2k / 4k / 8k，默认 4k</li><li>3.6-flash： 支持 2k / 4k，默认 2k（不支持 8k）</li></ul><p>仅 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景支持；Geometry 场景不生效。</p>
     * @param string $TexFmt <p>纹理贴图格式。可选值：png、jpeg、jpg、webp。默认 jpeg。仅 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景支持；Geometry 场景不生效。</p>
     * @param boolean $BakeLighting <p>是否将输入图中的光照效果烘焙到贴图：true 保留原图光影，false 去除光照生成固有色贴图。默认 false。仅 3.6 / 3.6-flash 的 Normal（gen）与 Texture 场景支持；Geometry 场景不生效。</p>
     * @param float $AoStrength <p>AO（环境光遮蔽）强度，取值范围 [0, 1]，默认 0。支持范围：3.6 为 views2gen（Normal）与 views2texture；3.6-flash 为 text2gen / image2gen / views2gen（Normal）与 image2texture / views2texture。Geometry 及其他模型不生效。</p>
     * @param boolean $AddRma <p>是否额外输出 RMA 贴图。默认 false。仅 3.6 / 3.6-flash 的 image2texture / views2texture 支持；其他模型不生效。</p>
     * @param string $Footnote <p>业务自定义水印内容，生成在图片右下角。去除换行与空格后最多 16 个字符。支持 3.6 / 3.6-flash 的 gen（Normal）、text2geometry 及 image2texture / views2texture；image2geometry / views2geometry 不支持。</p>
     * @param AigcStoreCosParam $StoreCosParam <p>客户自有 COS 存储桶转存参数。传入后 Query 返回的模型文件与预览图 URL 会转存到指定桶并改写为桶内 URL；不传则使用服务端默认桶转存。需提前创建并授权对应角色。</p>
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
        if (array_key_exists("ModelVersion",$param) and $param["ModelVersion"] !== null) {
            $this->ModelVersion = $param["ModelVersion"];
        }

        if (array_key_exists("Prompt",$param) and $param["Prompt"] !== null) {
            $this->Prompt = $param["Prompt"];
        }

        if (array_key_exists("ImageUrl",$param) and $param["ImageUrl"] !== null) {
            $this->ImageUrl = $param["ImageUrl"];
        }

        if (array_key_exists("MultiViewImages",$param) and $param["MultiViewImages"] !== null) {
            $this->MultiViewImages = [];
            foreach ($param["MultiViewImages"] as $key => $value){
                $obj = new ViewImage();
                $obj->deserialize($value);
                array_push($this->MultiViewImages, $obj);
            }
        }

        if (array_key_exists("GenerateType",$param) and $param["GenerateType"] !== null) {
            $this->GenerateType = $param["GenerateType"];
        }

        if (array_key_exists("MeshUrl",$param) and $param["MeshUrl"] !== null) {
            $this->MeshUrl = $param["MeshUrl"];
        }

        if (array_key_exists("EnablePBR",$param) and $param["EnablePBR"] !== null) {
            $this->EnablePBR = $param["EnablePBR"];
        }

        if (array_key_exists("FaceCount",$param) and $param["FaceCount"] !== null) {
            $this->FaceCount = $param["FaceCount"];
        }

        if (array_key_exists("KeepUV",$param) and $param["KeepUV"] !== null) {
            $this->KeepUV = $param["KeepUV"];
        }

        if (array_key_exists("ResultFormat",$param) and $param["ResultFormat"] !== null) {
            $this->ResultFormat = $param["ResultFormat"];
        }

        if (array_key_exists("Seed",$param) and $param["Seed"] !== null) {
            $this->Seed = $param["Seed"];
        }

        if (array_key_exists("Style",$param) and $param["Style"] !== null) {
            $this->Style = $param["Style"];
        }

        if (array_key_exists("FaceStrictMode",$param) and $param["FaceStrictMode"] !== null) {
            $this->FaceStrictMode = $param["FaceStrictMode"];
        }

        if (array_key_exists("SeamLess",$param) and $param["SeamLess"] !== null) {
            $this->SeamLess = $param["SeamLess"];
        }

        if (array_key_exists("TexRes",$param) and $param["TexRes"] !== null) {
            $this->TexRes = $param["TexRes"];
        }

        if (array_key_exists("TexFmt",$param) and $param["TexFmt"] !== null) {
            $this->TexFmt = $param["TexFmt"];
        }

        if (array_key_exists("BakeLighting",$param) and $param["BakeLighting"] !== null) {
            $this->BakeLighting = $param["BakeLighting"];
        }

        if (array_key_exists("AoStrength",$param) and $param["AoStrength"] !== null) {
            $this->AoStrength = $param["AoStrength"];
        }

        if (array_key_exists("AddRma",$param) and $param["AddRma"] !== null) {
            $this->AddRma = $param["AddRma"];
        }

        if (array_key_exists("Footnote",$param) and $param["Footnote"] !== null) {
            $this->Footnote = $param["Footnote"];
        }

        if (array_key_exists("StoreCosParam",$param) and $param["StoreCosParam"] !== null) {
            $this->StoreCosParam = new AigcStoreCosParam();
            $this->StoreCosParam->deserialize($param["StoreCosParam"]);
        }
    }
}
